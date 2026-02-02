<?php
namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use yii\web\UploadedFile;
use yii\filters\AccessControl;
use common\models\Expense;
use common\models\CsvUpload;
use common\models\Team;
use common\models\TeamMember;
use common\models\Category;
use \yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\data\ActiveDataProvider;
use frontend\models\ExpenseSearch;
use frontend\models\TeamExpenseSearch;

class ExpenseController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['add', 'list', 'import-form', 'import-preview', 'import-bulk'],
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'] // only logged-in users
                    ]
                ]
            ]
        ];
    }

    //  ADD EXPENSE 
  public function actionAdd()
{
    $model  = new Expense();
    $userId = Yii::$app->user->id;
    $user   = Yii::$app->user->identity;

    // Owner ki teams (for dropdown)
    $teams = [];
    if ($user->role === 'owner') {
        $teams = Team::find()
            ->where(['owner_id' => $userId])
            ->all();
    }

    if ($model->load(Yii::$app->request->post())) {

        $model->user_id = $userId;
        $post = Yii::$app->request->post('Expense');

        // CATEGORY AUTO CREATE 
       $categoryName = trim($model->new_category);

        if ($categoryName === '') {
            $model->addError('new_category', 'Category is required.');
            return $this->render('add_expense', [
                'model' => $model,
                'teams' => $teams,
            ]);
        }

        $userId = Yii::$app->user->id;

        // owner-wise category search
        $category = Category::find()
            ->where('LOWER(name) = :name', [':name' => mb_strtolower($categoryName)])
            ->andWhere(['owner_id' => $userId])
            ->one();


        if (!$category) {
            $category = new Category();
            $category->name = ucfirst($categoryName);
            $category->owner_id = $userId;
            $category->save(false);
        }

        $model->category_id = $category->id;

           // OWNER LOGIC
        if ($user->role === 'owner') {

            // expense_type: personal or team
            if (($post['expense_type'] ?? '') === 'personal') {

                //  Personal expense
                $model->team_id = null;

            } else {

                // Team expense (selected team)
                $model->team_id = $post['team_id'] ?? null;
            }
        }
           // MEMBER LOGIC
        else {

            // member sirf apni team me add karega
            $member = TeamMember::find()
                ->where(['user_id' => $userId])
                ->one();

            $model->team_id = $member ? $member->team_id : null;
        }

        // Receipt upload
            $model->receiptFile = UploadedFile::getInstances($model, 'receiptFile');

        if (!empty($model->receiptFile)) {

            $uploadDir = "uploads/receipts/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $paths = [];

            foreach ($model->receiptFile as $file) {
                $fileName = uniqid("rcpt_") . "." . $file->extension;
                $filePath = $uploadDir . $fileName;

                if ($file->saveAs($filePath)) {
                    $paths[] = $filePath;
                }
            }

            $model->receipt = json_encode($paths);
        }

       if ($model->save(false)) {

        Yii::$app->session->setFlash('success', 'Expense added successfully!');
        if ($user->role === 'owner') {

            // personal expense
            if ($model->team_id === null) {
                return $this->redirect(['list']); // My Expenses
            }
            // team expense
            return $this->redirect(['team-expenses']);
        }
        
        // MEMBER CASE 

         if ($model->team_id === null) {
        // member not assigned to any team
        return $this->redirect(['list']); // My Expenses
    }

    // member assigned to team
    return $this->redirect(['team-expenses']);
    }

    }

    return $this->render('add_expense', [
        'model' => $model,
        'teams' => $teams,   // form ke dropdown ke liye
    ]);
}


    //  LIST EXPENSES 
    public function actionList()
    {
        $searchModel = new ExpenseSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('expense_list', [
            'searchModel'  => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    //  CSV UPLOAD FORM 
    public function actionImportForm()
    {
        $uploadModel = new CsvUpload();

        if (Yii::$app->request->isPost) {
            $uploadModel->csvFile = UploadedFile::getInstance($uploadModel, 'csvFile');

            if ($uploadModel->upload()) {
                return $this->redirect(['import-preview', 'file' => $uploadModel->savedPath]);
            }
        }

        return $this->render('import-form', ['uploadModel' => $uploadModel]);
    }

    public function actionTeamExpenseView($id)
    {
    $user   = Yii::$app->user->identity;
    $userId = $user->id;

    // OWNER: can view any team expense
    if ($user->role === 'owner') {
        $model = Expense::findOne($id);
    } 
    // MEMBER: can view only own team expense
    else {
        $model = Expense::findOne([
            'id' => $id,
            'user_id' => $userId
        ]);
    }

    if (!$model) {
        throw new NotFoundHttpException('Expense not found.');
    }

    // ensure it's a team expense
    if ($model->team_id === null) {
        throw new ForbiddenHttpException('Not a team expense.');
    }

    return $this->render('team_expense_view', [
        'model' => $model,
    ]);
    }

    public function actionUpdate($id)
{
    $user      = Yii::$app->user->identity;
    $userId    = $user->id;
    $returnUrl = Yii::$app->request->get('return');

    // FIND EXPENSE
    if ($user->role === 'owner') {
        $model = Expense::findOne($id);
    } else {
        $model = Expense::findOne([
            'id'      => $id,
            'user_id' => $userId,
        ]);
    }

    if (!$model) {
        throw new NotFoundHttpException('Expense not found.');
    }

    // BASIC SETUP
    $oldReceipt = $model->receipt;

    // existing receipts (IMPORTANT)
    $paths = [];
    if (!empty($oldReceipt)) {
        $oldFiles = json_decode($oldReceipt, true);
        $paths = is_array($oldFiles) ? $oldFiles : [$oldReceipt];
    }

    $isOwner = ($user->role === 'owner');
    $teams   = $isOwner
        ? Team::find()->where(['owner_id' => $userId])->all()
        : [];

    $model->expense_type = $model->team_id ? 'team' : 'personal';

    if ($model->category) {
        $model->new_category = $model->category->name;
    }

    // FORM SUBMIT
    if ($model->load(Yii::$app->request->post())) {

        $post = Yii::$app->request->post('Expense');

        // CATEGORY
        if (!empty($model->new_category)) {

            $categoryName = trim($model->new_category);

            $category = Category::find()
                ->where('LOWER(name) = :name', [
                    ':name' => mb_strtolower($categoryName),
                ])
                ->one();

            if (!$category) {
                $category = new Category();
                $category->name = ucfirst($categoryName);
                $category->save(false);
            }

            $model->category_id = $category->id;
        }

        // OWNER / MEMBER LOGIC
        if ($isOwner) {
            if (($post['expense_type'] ?? '') === 'personal') {
                $model->team_id = null;
            } else {
                $model->team_id = $post['team_id'] ?? $model->team_id;
            }
        } else {
            $member = TeamMember::find()->where(['user_id' => $userId])->one();
            $model->team_id = $member ? $member->team_id : null;
        }

        // RECEIPTS
        $model->receiptFile = UploadedFile::getInstancesByName('Expense[receiptFile]');
        $model->receiptFile = $model->receiptFile ?? [];

        // ❗ VALIDATION FIRST
        if (!$model->validate()) {
            return $this->render('edit_expense', [
                'model'          => $model,
                'oldReceipt'     => $oldReceipt,
                'teams'          => $teams,
                'isOwner'        => $isOwner,
                'selectedTeamId' => $model->team_id,
                'returnUrl'      => $returnUrl,
            ]);
        }

        // FILE UPLOAD (AFTER VALIDATION)
        if (!empty($model->receiptFile)) {

            $uploadDir = 'uploads/receipts/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            foreach ($model->receiptFile as $file) {
                $fileName = uniqid('rcpt_') . '.' . $file->extension;
                $filePath = $uploadDir . $fileName;

                if ($file->saveAs($filePath)) {
                    $paths[] = $filePath;
                }
            }
        }

        $model->receipt    = !empty($paths) ? json_encode($paths) : null;
        $model->updated_at = time();

        // SAVE (WITH VALIDATION)
        if ($model->save(false)) {

            Yii::$app->session->setFlash('success', 'Expense updated successfully!');

            if ($returnUrl) {
                return $this->redirect($returnUrl);
            }

            if ($isOwner) {
                return $model->team_id === null
                    ? $this->redirect(['list'])
                    : $this->redirect(['team-expenses']);
            }

            return $this->redirect(['list']);
        }
    }

    // INITIAL RENDER
    return $this->render('edit_expense', [
        'model'          => $model,
        'oldReceipt'     => $oldReceipt,
        'teams'          => $teams,
        'isOwner'        => $isOwner,
        'selectedTeamId' => $model->team_id,
        'returnUrl'      => $returnUrl,
    ]);
}


   public function actionDelete($id)
{
    $user   = Yii::$app->user->identity;
    $userId = $user->id;

      // FIND EXPENSE 

    if ($user->role === 'owner') {
        // owner can delete ANY team expense
        $model = Expense::findOne(['id' => $id]);
    } else {
        // member can delete ONLY own expense
        $model = Expense::findOne([
            'id' => $id,
            'user_id' => $userId,
        ]);
    }

    if (!$model) {
        Yii::$app->session->setFlash('danger', 'Expense not found.');
        return $this->redirect(['team-expenses']);
    }

    // store team_id before delete (for redirect)
    $teamId = $model->team_id;

    // delete receipt file
      if (!empty($model->receipt)) {

        $files = json_decode($model->receipt, true);
        if (!is_array($files)) {
            $files = [$model->receipt];
        }

        foreach ($files as $file) {
            $path = Yii::getAlias('@frontend/web/') . $file;
            if (file_exists($path)) {
                @unlink($path);
            }
        }
    }

    // delete expense
    $model->delete();

    Yii::$app->session->setFlash('success', 'Expense deleted successfully!');

    // OWNER
    if ($user->role === 'owner') {

        // personal expense
        if ($teamId === null) {
            return $this->redirect(['list']); // My Expenses
        }

        // team expense
        return $this->redirect(['team-expenses']);
    }

    // MEMBER → always team expenses
    return $this->redirect(['team-expenses']);
}

public function actionDeleteReceipt($id, $index)
{
    $user = Yii::$app->user->identity;

    // expense find (owner/member check optional)
    $model = Expense::findOne($id);

    if (!$model || empty($model->receipt)) {
        throw new NotFoundHttpException('Receipt not found.');
    }

    $files = json_decode($model->receipt, true);

    if (!is_array($files) || !isset($files[$index])) {
        throw new NotFoundHttpException('Invalid receipt.');
    }

    // delete file from server
    $path = Yii::getAlias('@frontend/web/') . $files[$index];
    if (file_exists($path)) {
        @unlink($path);
    }

    // remove only that receipt
    unset($files[$index]);
    $files = array_values($files); // reindex array

    // save updated JSON
    $model->receipt = !empty($files) ? json_encode($files) : null;
    $model->save(false);

    Yii::$app->session->setFlash('success', 'Receipt deleted successfully.');

    return $this->redirect(
        Yii::$app->request->get('return', ['expense/update', 'id' => $id])
    );
}

    //  PREVIEW CSV 
    public function actionImportPreview($file)
    {
        $rows = [];
        if (file_exists($file)) {
            if (($handle = fopen($file, "r")) !== false) {
                while (($data = fgetcsv($handle, 1000, ",")) !== false) {
                    $rows[] = $data;
                }
                fclose($handle);
            }
        }

        return $this->render('import-preview', [
            'rows' => $rows,
            'file' => $file
        ]);
    }

    // IMPORT CSV TO DB 
    public function actionImportBulk()
{
    $file = Yii::$app->request->post('file_path');

    if (!$file || !file_exists($file)) {
        Yii::$app->session->setFlash('danger', 'CSV file not found.');
        return $this->redirect(['import-form']);
    }

    if (($handle = fopen($file, "r")) !== false) {

        // remove first row headers in CSV
        $firstRow = true;

        while (($data = fgetcsv($handle, 1000, ",")) !== false) {

            if ($firstRow) { 
                $firstRow = false; 
                continue; 
            }

            $expense = new Expense();
            $expense->user_id = Yii::$app->user->id;
            $expense->category = $data[0] ?? '';
            $expense->amount = $data[1] ?? 0;
            $expense->description = $data[2] ?? '';
            $expense->status = $data[3] ?? 'paid';
            $expense->date = $data[4] ?? date('Y-m-d');
            $expense->created_at = time();
            $expense->updated_at = time();

            $expense->save(false);
        }

        fclose($handle);
    }

    // SUCCESS MESSAGE
    Yii::$app->session->setFlash('success', 'CSV imported successfully!');

    // REDIRECT TO LIST PAGE
    return $this->redirect(['list']);
}

public function actionHistory()
{
    $query = Expense::find()
        ->alias('e')
        ->joinWith(['category c'])
        ->where(['e.user_id' => Yii::$app->user->id])
        ->orderBy(['e.date' => SORT_DESC]);

    $request = Yii::$app->request;

    // Filters
      if ($categoryName = $request->get('category_name')) {
        $query->andWhere(['like', 'c.name', $categoryName]);
    }

    if ($status = $request->get('status')) {
        $query->andWhere(['status' => $status]);
    }

    if ($start = $request->get('start')) {
        $query->andWhere(['>=', 'date', $start]);
    }

    if ($end = $request->get('end')) {
        $query->andWhere(['<=', 'date', $end]);
    }

    if ($min = $request->get('min')) {
        $query->andWhere(['>=', 'amount', $min]);
    }

    if ($max = $request->get('max')) {
        $query->andWhere(['<=', 'amount', $max]);
    }

     if ($request->get('receipt') === 'with') {
        $query->andWhere(['IS NOT', 'receipt', null]);   
    }

    if ($request->get('receipt') === 'without') {
        $query->andWhere(['receipt' => null]);        
    }

     $type = $request->get('type');

    if ($type === 'personal') {
        $query->andWhere(['e.team_id' => null]);
    }

    if ($type === 'team') {
        $query->andWhere(['IS NOT', 'e.team_id', null]);
    }

    $dataProvider = new ActiveDataProvider([
        'query' => $query,
        'pagination' => [
            'pageSize' => 20,
        ]
    ]);

    return $this->render('history', [
        'expenses' => $dataProvider->models,   
    ]);
}

public function actionTeamExpenses()
{
    $userId = Yii::$app->user->id;
    $user   = Yii::$app->user->identity;

    // OWNER
    if ($user->role === 'owner') {

        $teams = Team::find()->where(['owner_id' => $userId])->all();
        if (empty($teams)) {
            return $this->render('not-in-team');
        }

        $teamIds = array_column($teams, 'id');
        $selectedTeamId = Yii::$app->request->get('team_id', 'all');

        $searchModel = new TeamExpenseSearch();

        if ($selectedTeamId !== 'all') {
            $teamIds = [$selectedTeamId];
        }

        $dataProvider = $searchModel->search(
            Yii::$app->request->queryParams,
            $teamIds
        );

        return $this->render('team_expenses', [
            'searchModel'   => $searchModel,
            'dataProvider'  => $dataProvider,
            'teams'         => $teams,
            'selectedTeamId'=> $selectedTeamId,
            'isOwner'       => true,
        ]);
    }

    // MEMBER
    $member = TeamMember::find()->where(['user_id' => $userId])->one();
    if (!$member) {
        return $this->render('not-in-team');
    }

    $searchModel = new TeamExpenseSearch();
    $dataProvider = $searchModel->search(
        Yii::$app->request->queryParams,
        [$member->team_id]
    );

    return $this->render('team_expenses', [
        'searchModel'  => $searchModel,
        'dataProvider' => $dataProvider,
        'isOwner'      => false,
    ]);
}

public function actionView($id)
{
    $user   = Yii::$app->user->identity;
    $userId = $user->id;

    // OWNER: can view own personal expenses
    if ($user->role === 'owner') {

        $model = Expense::find()
            ->where([
                'id'      => $id,
                'user_id' => $userId,
                'team_id' => null, // personal expense only
            ])
            ->one();

    } 
    // MEMBER: can view only own personal expenses
    else {

        $model = Expense::find()
            ->where([
                'id'      => $id,
                'user_id' => $userId,
                'team_id' => null, // personal expense only
            ])
            ->one();
    }

    if (!$model) {
        throw new NotFoundHttpException('Expense not found or access denied.');
    }

    return $this->render('expense_list_view', [
        'model' => $model,
    ]);
}




}
