<?php

namespace frontend\controllers;

use Yii;
use common\models\Team;
use common\models\TeamMember;
use common\models\User;
use frontend\models\TeamSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;

class TeamController extends Controller
{
    public function behaviors()
    {
        return [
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
        ];
    }

    public function actionIndex()
    {
        $searchModel = new TeamSearch();
        $params = Yii::$app->request->queryParams;
        $params['TeamSearch']['owner_id'] = Yii::$app->user->id;

        $dataProvider = $searchModel->search($params);

        return $this->render('index', [
            'searchModel'  => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }


    public function actionView($id)
    {
        $model = $this->findModel($id);

        if ($model->owner_id != Yii::$app->user->id) {
            throw new ForbiddenHttpException("Not allowed.");
        }

        return $this->render('view', ['model' => $model]);
    }

public function actionCreate()
{
    $model = new Team();
    $model->owner_id = Yii::$app->user->id;

    if ($model->load(Yii::$app->request->post()) && $model->save()) {
        
        /** @var \common\models\User $user */
         $user = Yii::$app->user->identity;

        if ($user->role !== 'owner') {
            $user->role = 'owner';
            $user->save(false);
        }

        $teamMember = new TeamMember();
        $teamMember->team_id = $model->id;          // newly created team id
        $teamMember->user_id = $user->id;           // owner user id
        $teamMember->role = 'owner';
        $teamMember->save(false);

        Yii::$app->session->setFlash('success', 'Team created successfully!');
        return $this->redirect(['index']);
    }

    return $this->render('create', ['model' => $model]);
}


   public function actionUpdate($id)
{
    $model = $this->findModel($id);

    if ($model->owner_id != Yii::$app->user->id) {
        throw new ForbiddenHttpException("Not allowed.");
    }

    if ($model->load(Yii::$app->request->post()) && $model->save()) {
        Yii::$app->session->setFlash('success', 'Team updated successfully!');
        return $this->redirect(['view', 'id' => $model->id]);
    }

    return $this->render('update', ['model' => $model]);
}


    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        if ($model->owner_id != Yii::$app->user->id) {
            throw new ForbiddenHttpException("Not allowed.");
        }

        // Delete team members first
        TeamMember::deleteAll(['team_id' => $model->id]);

        $model->delete();

        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = Team::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Team not found.');
    }

    public function actionMyTeam()
{
    $user = Yii::$app->user->identity;

    // Only member can access
    if ($user->role !== 'member') {
        throw new ForbiddenHttpException("Only team members can view this page.");
    }

    // Find team where this member is assigned
    $teamMember = TeamMember::find()
        ->where(['user_id' => $user->id])
        ->one();

    if (!$teamMember) {
        return $this->render('my-team-empty'); // if not in any team
    }

    $team = $teamMember->team;
    $owner = $team->owner;

    $members = TeamMember::find()
        ->where(['team_id' => $team->id])
        ->all();

    return $this->render('my-team', [
        'team' => $team,
        'owner' => $owner,
        'members' => $members,
    ]);
}

}
