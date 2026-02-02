<?php

namespace backend\controllers;

use common\models\LoginForm;
use Yii;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use common\models\Expense; 
use common\models\User;
use yii\base\InvalidArgumentException;
use yii\web\BadRequestHttpException;
use yii\helpers\ArrayHelper;
use yii\db\Expression;
use common\models\Category;
use backend\models\PasswordResetRequestForm;
use backend\models\ResetPasswordForm;
/**
 * Site controller
 */
class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
{
    return [
        'access' => [
            'class' => AccessControl::class,
            'rules' => [

                [
                    'actions' => ['login', 'error', 'request-password-reset', 'reset-password'],
                    'allow' => true,
                ],

                [
                    'actions' => ['logout', 'index'],
                    'allow' => true,
                    'roles' => ['@'],
                    'matchCallback' => function () {
                        return Yii::$app->user->identity->role === 'admin';
                    }
                ],
            ],
        ],

        'verbs' => [
            'class' => VerbFilter::class,
            'actions' => [
                'logout' => ['post'],
            ],
        ],
    ];
}


    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => \yii\web\ErrorAction::class,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
public function actionIndex()
{
    //  TOTAL USERS 
    $totalUsers = User::find()->count();

    $totalCategories = Category::find()->count();

    //  TOTAL EXPENSES 
    $totalExpenses = Expense::find()->sum('amount') ?: 0;

    //  MONTHLY EXPENSES 
    $monthlyExpenses = Expense::find()
        ->andWhere(['between', 'date', date('Y-m-01'), date('Y-m-t')])
        ->sum('amount') ?: 0;

    //  CATEGORY PIE CHART 
    $categoryData = (new \yii\db\Query())
    ->select([
        'c.name AS category',
        'SUM(e.amount) AS total'
    ])
    ->from('{{%expense}} e')
    ->innerJoin('{{%category}} c', 'c.id = e.category_id')
    ->groupBy(['e.category_id', 'c.name'])
    ->orderBy(['c.name' => SORT_ASC])
    ->all();


    //  MONTHLY BAR CHART 
    $monthlyData = (new \yii\db\Query())
    ->select([
        new Expression("DATE_FORMAT(date, '%b %Y') AS month"),
        new Expression("SUM(amount) AS total")
    ])
    ->from('{{%expense}}')
    ->groupBy(new Expression("YEAR(date), MONTH(date)"))
    ->orderBy(new Expression("YEAR(date), MONTH(date)"))
    ->all();

$monthlyLabels = array_column($monthlyData, 'month');
$monthlyTotals = array_map('floatval', array_column($monthlyData, 'total'));


    return $this->render('index', [
        'totalUsers' => $totalUsers,
        'totalExpenses' => $totalExpenses,
        'totalCategories' => $totalCategories,
        'monthlyExpenses' => $monthlyExpenses,
        'categoryData' => $categoryData,
        'monthlyLabels' => $monthlyLabels,
        'monthlyTotals' => $monthlyTotals,
    ]);
}


    /**
     * Login action.
     *
     * @return string|Response
     */

public function actionLogin()
{
    $this->layout = "blank";

    if (!Yii::$app->user->isGuest) {
        return $this->goHome();
    }

    $model = new LoginForm();

    if ($model->load(Yii::$app->request->post()) && $model->login()) {

        // Non-admin users are not allowed in backend
        if (Yii::$app->user->identity->role !== 'admin') {
            Yii::$app->user->logout();
            Yii::$app->session->setFlash('error', 'Incorrect login details. Please try again.');
            return $this->redirect(['login']);
        }

        // Admin login successful
        return $this->goBack();
    }

    $model->password = '';

    return $this->render('login', [
        'model' => $model,
    ]);
}

    /**
     * Requests password reset.
     *
     * @return mixed
     */
    public function actionRequestPasswordReset()
    {
        $this->layout = 'blank';
        $model = new PasswordResetRequestForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail()) {
                Yii::$app->session->setFlash('success', 'Check your email for further instructions.');

                return $this->redirect(['site/login']);
            }

            Yii::$app->session->setFlash('error', 'Sorry, we are unable to reset password for the provided email address.');
        }

        return $this->render('requestPasswordResetToken', [
            'model' => $model,
        ]);
    }

    /**
     * Resets password.
     *
     * @param string $token
     * @return mixed
     * @throws BadRequestHttpException
     */
    public function actionResetPassword($token)
    {
        $this->layout = 'blank';
        try {
            $model = new ResetPasswordForm($token);
        } catch (InvalidArgumentException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->resetPassword()) {
            Yii::$app->session->setFlash('success', 'New password saved.');

            return $this->redirect(['site/login']);
        }

        return $this->render('resetPassword', [
            'model' => $model,
        ]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }
}
