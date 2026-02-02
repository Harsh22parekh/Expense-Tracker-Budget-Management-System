<?php

namespace frontend\controllers;

use yii;
use common\models\Budget;
use common\models\BudgetSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use common\models\Category;
use common\models\Team;
use common\models\Company;

/**
 * BudgetController implements the CRUD actions for Budget model.
 */
class BudgetController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
       return [
        'access' => [
            'class' => AccessControl::class,
            'rules' => [
                [
                    'allow' => true,
                    'roles' => ['@'],
                    'matchCallback' => function () {

                         /** @var \common\models\User $user */
                         $user = Yii::$app->user->identity;

                        // OWNER → full access
                        if ($user->role === 'owner') {
                            return true;
                        }

                        // NORMAL USER (no team) → only personal budget
                        if ($user->role === 'member' && !$user->belongsToTeam()) {
                            return true;
                        }

                        // TEAM MEMBER → no budget access
                        return false;
                    }
                ]
            ],
        ],
    ];
    }

    /**
     * Lists all Budget models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new BudgetSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Budget model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Budget model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
 public function actionCreate()
{
    $model = new Budget();
    $ownerId = Yii::$app->user->id;
    $model->owner_id = $ownerId;

    $categories = Category::find()
        ->where(['owner_id' => $ownerId])
        ->orderBy(['name' => SORT_ASC])
        ->all();

    $teams = Team::find()
        ->where(['owner_id' => $ownerId])
        ->orderBy(['name' => SORT_ASC])
        ->all();


    if ($model->load(Yii::$app->request->post())) {

            if (empty($model->team_id)) {
            $model->team_id = null;
        }

        if (!empty($model->new_category)) {
            $categoryName = trim($model->new_category);

            $category = Category::find()
                ->where(['name' => $categoryName, 'owner_id' => $ownerId])
                ->one();

            if (!$category) {
                $category = new Category([
                    'name' => $categoryName,
                    'owner_id' => $ownerId
                ]);
                $category->save(false);
            }

            $model->category_id = $category->id;
        }

        if ($model->save()) {
            Yii::$app->session->setFlash('success', 'Budget created successfully.');
            return $this->redirect(['index']);
        }
    }

    return $this->render('create', [
        'model' => $model,
        'categories' => $categories,
        'teams'      => $teams,
    ]);
}

    /**
     * Updates an existing Budget model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
   public function actionUpdate($id)
{
    $model = $this->findModel($id);
    $ownerId = $model->owner_id; // owner locked

    // Owner wise categories
    $categories = Category::find()
        ->where(['owner_id' => $ownerId])
        ->orderBy(['name' => SORT_ASC])
        ->all();

    // Owner ki teams
    $teams = Team::find()
        ->where(['owner_id' => $ownerId])
        ->orderBy(['name' => SORT_ASC])
        ->all();

    if ($this->request->isPost && $model->load($this->request->post())) {

        // owner force
        $model->owner_id = $ownerId;

        //  team_id empty = personal budget
        if (empty($model->team_id)) {
            $model->team_id = null;
        }

        //  New category handle
        if (!empty($model->new_category)) {

            $categoryName = trim($model->new_category);

            $category = Category::find()
                ->where([
                    'name' => $categoryName,
                    'owner_id' => $ownerId
                ])
                ->one();

            if (!$category) {
                $category = new Category();
                $category->name = $categoryName;
                $category->owner_id = $ownerId;
                $category->save(false);
            }

            $model->category_id = $category->id;
        }

        if ($model->save()) {
           Yii::$app->session->setFlash('success', 'Budget updated successfully.');
            return $this->redirect(['view', 'id' => $model->id]);
        }
    }

    return $this->render('update', [
        'model'      => $model,
        'categories' => $categories,
        'teams'      => $teams,
    ]);
}

    /**
     * Deletes an existing Budget model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        Yii::$app->session->setFlash('danger', 'Budget deleted successfully.');

        return $this->redirect(['index']);
    }

    /**
     * Finds the Budget model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Budget the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Budget::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
