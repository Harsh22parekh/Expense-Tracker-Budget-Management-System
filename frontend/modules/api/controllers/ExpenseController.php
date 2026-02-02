<?php
namespace frontend\modules\api\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use common\models\Expense;
use common\models\Category;
use common\models\ExpenseSplit;
use common\models\TeamMember;

class ExpenseController extends Controller
{
    public $enableCsrfValidation = false;

    public function behaviors()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        return parent::behaviors();
    }

    // POST /api/expenses  → Create Expense
     
    public function actionCreate()
    {
        if (Yii::$app->user->isGuest) {
            return ['status' => false, 'message' => 'Unauthorized'];
        }

        $model = new Expense();
        $model->scenario = 'default';
        $data = Yii::$app->request->post();

        // category auto-create
        if (!empty($data['category'])) {
            $category = Category::findOne(['name' => $data['category']]);
            if (!$category) {
                $category = new Category(['name' => $data['category']]);
                $category->save(false);
            }
            $model->category_id = $category->id;
        }

        $model->load($data, '');
        $model->user_id = Yii::$app->user->id;

        if ($model->save()) {
            return [
                'status' => true,
                'message' => 'Expense created',
                'data' => $model
            ];
        }

        return ['status' => false, 'errors' => $model->errors];
    }

    // GET /api/expenses → List with filters
    public function actionIndex()
    {
        if (Yii::$app->user->isGuest) {
            return ['status' => false, 'message' => 'Unauthorized'];
        }

        $query = Expense::find()
            ->where(['user_id' => Yii::$app->user->id]);

        $req = Yii::$app->request;

        if ($req->get('category')) {
            $query->joinWith('category c')
                ->andWhere(['c.name' => $req->get('category')]);
        }

        if ($req->get('min_amount')) {
            $query->andWhere(['>=', 'amount', $req->get('min_amount')]);
        }

        if ($req->get('max_amount')) {
            $query->andWhere(['<=', 'amount', $req->get('max_amount')]);
        }


        if ($req->get('from') && $req->get('to')) {
            $query->andWhere(['between', 'date', $req->get('from'), $req->get('to')]);
        }

        return [
            'status' => true,
            'data' => $query->orderBy(['date' => SORT_DESC])->all()
        ];
    }

    // GET /api/expenses/{id}
    public function actionView($id)
    {
        $model = Expense::findOne([
            'id' => $id,
            'user_id' => Yii::$app->user->id
        ]);

        if (!$model) {
            throw new NotFoundHttpException('Expense not found');
        }

        return ['status' => true, 'data' => $model];
    }

    // PUT /api/expenses/{id}
     
    public function actionUpdate($id)
    {
        $model = Expense::findOne([
            'id' => $id,
            'user_id' => Yii::$app->user->id
        ]);

        if (!$model) {
            throw new NotFoundHttpException('Expense not found');
        }

        $data = Yii::$app->request->bodyParams;

        if (!empty($data['category'])) {
            $category = Category::findOne(['name' => $data['category']]);
            if (!$category) {
                $category = new Category(['name' => $data['category']]);
                $category->save(false);
            }
            $model->category_id = $category->id;
        }

        $model->load($data, '');

        if ($model->save()) {
            return ['status' => true, 'message' => 'Expense updated'];
        }

        return ['status' => false, 'errors' => $model->errors];
    }

    // DELETE /api/expenses/{id}
     
    public function actionDelete($id)
    {
        $model = Expense::findOne([
            'id' => $id,
            'user_id' => Yii::$app->user->id
        ]);

        if (!$model) {
            throw new NotFoundHttpException('Expense not found');
        }

        $model->delete();
        return ['status' => true, 'message' => 'Expense deleted'];
    }

    // POST /api/expenses/import → CSV Import
    
    public function actionImport()
    {
        $file = UploadedFile::getInstanceByName('file');

        if (!$file) {
            return ['status' => false, 'message' => 'CSV file required'];
        }

        $handle = fopen($file->tempName, 'r');
        $count = 0;

        while (($row = fgetcsv($handle)) !== false) {
            [$amount, $categoryName, $date, $desc] = $row;

            $category = Category::findOne(['name' => $categoryName]);
            if (!$category) {
                $category = new Category(['name' => $categoryName]);
                $category->save(false);
            }

            $expense = new Expense([
                'user_id' => Yii::$app->user->id,
                'amount' => $amount,
                'category_id' => $category->id,
                'date' => $date,
                'description' => $desc
            ]);
            $expense->save(false);
            $count++;
        }

        fclose($handle);

        return ['status' => true, 'message' => "$count expenses imported"];
    }

    // POST /api/expenses/{id}/split
    
   public function actionSplit($id)
{
    if (Yii::$app->user->isGuest) {
        return ['status' => false, 'message' => 'Unauthorized'];
    }

    $expense = Expense::findOne([
        'id' => $id,
        'user_id' => Yii::$app->user->id
    ]);

    if (!$expense) {
        throw new NotFoundHttpException('Expense not found');
    }

    $splits = Yii::$app->request->bodyParams['splits'] ?? [];

    if (empty($splits)) {
        return ['status' => false, 'message' => 'Splits required'];
    }

    // amount validation
    $total = 0;
    foreach ($splits as $split) {
        $total += (float)$split['amount'];
    }

    if ($total != $expense->amount) {
        return [
            'status' => false,
            'message' => 'Split total must equal expense amount'
        ];
    }

    // TEAM MEMBER VALIDATION (ADD THIS)
    foreach ($splits as $split) {
        $memberExists = TeamMember::find()
            ->where([
                'team_id' => $expense->team_id,
                'user_id' => $split['user_id'],
            ])
            ->exists();

        if (!$memberExists) {
            return [
                'status' => false,
                'message' => 'User ' . $split['user_id'] . ' is not part of this team'
            ];
        }
    }

    // DB TRANSACTION
    $transaction = Yii::$app->db->beginTransaction();

    try {
        ExpenseSplit::deleteAll(['expense_id' => $expense->id]);

        foreach ($splits as $split) {
            $expenseSplit = new ExpenseSplit();
            $expenseSplit->expense_id = $expense->id;
            $expenseSplit->user_id = $split['user_id'];
            $expenseSplit->amount = $split['amount'];
            $expenseSplit->created_at = time();
            $expenseSplit->save(false);
        }

        $transaction->commit();

        return [
            'status' => true,
            'message' => 'Expense split saved successfully'
        ];
    } catch (\Exception $e) {
        $transaction->rollBack();
        return [
            'status' => false,
            'message' => 'Failed to split expense'
        ];
    }
}

}
