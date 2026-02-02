<?php

namespace frontend\controllers;

use Yii;
use common\models\TeamMember;
use common\models\Team;
use common\models\User;
use frontend\models\TeamMemberSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

/**
 * TeamMemberController implements the CRUD actions for TeamMember model.
 */
class TeamMemberController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'view', 'create', 'update', 'delete'],
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function($rule, $action) {
                            return Yii::$app->user->identity->role === 'owner';
                        }
                    ]
                ]
            ],
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all TeamMember models.
     *
     * @return string
     */
public function actionIndex()
{
    $searchModel = new TeamMemberSearch();

    // Yahan owner id pass kar dete hain
    $searchParams = $this->request->queryParams;
    $searchParams['owner_id'] = Yii::$app->user->id;

    $dataProvider = $searchModel->search($searchParams);

    return $this->render('index', [
        'searchModel' => $searchModel,
        'dataProvider' => $dataProvider,
    ]);
}



    /**
     * Displays a single TeamMember model.
     * @param int $id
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
     * Creates a new TeamMember model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        
        $model = new TeamMember();

        //Current owner ki teams ka dropdown data
        $teamList = Team::find()
            ->where(['owner_id' => Yii::$app->user->id])
            ->select(['name', 'id'])   // column 'name' from your table
            ->indexBy('id')
            ->column();

        //Form submit handle
        if ($model->load(Yii::$app->request->post())) {

            if ($model->validate() && $model->save(false)) {
                Yii::$app->session->setFlash('success', 'Member added successfully!');
                return $this->redirect(['index']);
            }
        }

        // Form show karega with $teamList
        return $this->render('create', [
            'model'    => $model,
            'teamList' => $teamList,
        ]);
    }

    /**
     * Updates an existing TeamMember model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
   public function actionUpdate($id)
{
    $model = $this->findModel($id);

    if ($model->load(Yii::$app->request->post()) && $model->save()) {

        Yii::$app->session->setFlash('success', 'Member updated successfully! Team transferred if changed.');

        return $this->redirect(['index']);
    }

    $ownerId = Yii::$app->user->id;
    
    $teamList = Team::find()
        ->select(['name', 'id'])
        ->where(['owner_id' => $ownerId]) // correct column
        ->indexBy('id')
        ->column();


    return $this->render('update', [
        'model' => $model,
        'teamList' => $teamList
    ]);
}



    /**
     * Deletes an existing TeamMember model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the TeamMember model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id
     * @return TeamMember the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = TeamMember::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
