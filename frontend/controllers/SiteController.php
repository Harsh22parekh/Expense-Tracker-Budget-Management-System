<?php

namespace frontend\controllers;

use frontend\models\ResendVerificationEmailForm;
use frontend\models\VerifyEmailForm;
use Yii;
use yii\base\InvalidArgumentException;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use common\models\LoginForm;
use frontend\models\PasswordResetRequestForm;
use frontend\models\ResetPasswordForm;
use frontend\models\SignupForm;
use frontend\models\ContactForm;
use yii\web\UploadedFile;
use common\models\Expense;
use common\models\User;
use common\models\Category;
use yii\db\Expression;
use common\models\Team;
use common\models\Budget;
use yii\db\Query;
use common\models\TeamMember;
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
                    'actions' => ['login', 'signup', 'verify-email', 'resend-verification-email', 'error'],
                    'allow' => true,
                    'roles' => ['?'], // guests allowed
                ],
                [
                    
                    'allow' => true,
                    'roles' => ['@'], // logged-in users only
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
            'captcha' => [
                'class' => \yii\captcha\CaptchaAction::class,
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return mixed
     */
    public function actionIndex()
{

     // Skip dashboard logic during tests
    if (YII_ENV_TEST) {
        return $this->render('index-test');
    }

    $userId = Yii::$app->user->id;
    $user   = Yii::$app->user->identity;
    
    $isOwner  = ($user->role === 'owner');
    $isMember = ($user->role === 'member');
    $budgetOwnerId = $userId;

    if ($isMember) {

    $teamId = TeamMember::find()
        ->select('team_id')
        ->where(['user_id' => $userId])
        ->scalar();

    if ($teamId) {
        $budgetOwnerId = Team::find()
            ->select('owner_id')
            ->where(['id' => $teamId])
            ->scalar();
    }
}

     // SCOPE HANDLING
    $scope = Yii::$app->request->get('scope', 'personal');

    // Member can use only personal or team_all
    if ($isMember && !in_array($scope, ['personal', 'team_all'])) {
        $scope = 'personal';
    }

    $baseQuery = Expense::find()->alias('e');

if ($scope === 'personal') {

    // Owner OR Member → ONLY own personal expenses
if ($isOwner) {
        // Owner → only personal
        $baseQuery->where([
            'e.user_id' => $userId,
            'e.team_id' => null
        ]);
    } else {
        // Member → all his expenses
        $baseQuery->where([
            'e.user_id' => $userId
        ]);
    }
    
} elseif ($scope === 'team_all') {

    if ($isOwner) {

        // Owner → ALL team expenses
        $baseQuery->where(['IS NOT', 'e.team_id', null]);

    } else {

        // Member → ONLY his team expenses
        $teamId = TeamMember::find()
            ->select('team_id')
            ->where(['user_id' => $userId])
            ->scalar();

        $baseQuery->where(['e.team_id' => $teamId]);
    }

} elseif ($isOwner && str_starts_with($scope, 'team_')) {

    // Owner → specific team
    $teamId = (int) str_replace('team_', '', $scope);
    $baseQuery->where(['e.team_id' => $teamId]);



    } elseif ($isOwner && str_starts_with($scope, 'team_')) {

        // Owner → specific team
        $teamId = (int) str_replace('team_', '', $scope);
        $baseQuery->where(['e.team_id' => $teamId]);
    }

    $monthStart = date('Y-m-01');
    $monthEnd   = date('Y-m-t');

// total expenses
$totalExpenses = (clone $baseQuery)->sum('e.amount') ?? 0;

// current month expenses
$monthlyExpenses = (clone $baseQuery)
    ->andWhere(['between', 'e.date', $monthStart, $monthEnd])
    ->sum('e.amount') ?? 0;
    
// dynamic monthly budget (AUTO SPLIT)
$budgetQuery = Budget::find()
    ->where([
        'owner_id' => $budgetOwnerId,
    ])
    ->andWhere(['<=', 'start_date', $monthStart])
    ->andWhere(['>=', 'end_date', $monthEnd]);

// SCOPE APPLY
if ($scope === 'personal') {

    // Personal budget
    $budgetQuery->andWhere(['team_id' => null]);

} elseif ($scope === 'team_all') {

    // All team budgets
    $budgetQuery->andWhere(['IS NOT', 'team_id', null]);

} elseif ($isOwner && str_starts_with($scope, 'team_')) {

    // Specific team budget
    $teamId = (int) str_replace('team_', '', $scope);
    $budgetQuery->andWhere(['team_id' => $teamId]);
}

// FETCH ALL MATCHING BUDGETS
$budgets = $budgetQuery->all();

// MONTHLY EQUIVALENT CALCULATION
$monthlyBudget = 0;

foreach ($budgets as $budget) {

    if ($budget->period_type === 'monthly') {

        $monthlyBudget += $budget->amount;

    } elseif ($budget->period_type === 'quarterly') {

        $monthlyBudget += $budget->amount / 3;

    } elseif ($budget->period_type === 'annual') {

        $monthlyBudget += $budget->amount / 12;
    }
}

$percentageUsed = 0;
$budgetAlert = null;
$budgetAlertType = null;

if ($monthlyBudget > 0) {
    $percentageUsed = ($monthlyExpenses / $monthlyBudget) * 100;

    if ($percentageUsed >= 100) {
        $budgetAlert = 'Budget exceeded';
        $budgetAlertType = 'danger';
    } elseif ($percentageUsed >= 90) {
        $budgetAlert = 'Critical: 90% budget used';
        $budgetAlertType = 'warning';
    } elseif ($percentageUsed >= 80) {
        $budgetAlert = 'Warning: 80% budget used';
        $budgetAlertType = 'info';
    }
}

// remaining
$remaining = $monthlyBudget - $monthlyExpenses;

    // CATEGORY PIE

    $categoryData = (clone $baseQuery)
        ->select(['c.name AS category', 'SUM(e.amount) AS total'])
        ->innerJoin('category c', 'c.id = e.category_id')
        ->groupBy(['c.id', 'c.name'])
        ->asArray()
        ->all();

    // MONTHLY TREND
     
    $trend = (new Query())
        ->select([
            new Expression("DATE_FORMAT(date, '%b') AS month"),
            new Expression("SUM(amount) AS total")
        ])
        ->from(['e' => 'expense'])
        ->where($baseQuery->where)
        ->groupBy(new Expression("DATE_FORMAT(date, '%Y-%m')"))
        ->orderBy(new Expression("MIN(date) ASC"))
        ->limit(6)
        ->all();

    // RECENT HISTORY 

    $history = Expense::find()
        ->where(['user_id' => $userId])
        ->orderBy(['date' => SORT_DESC])
        ->limit(5)
        ->all();

    // TEAMS (ONLY OWNER)

    $teams = [];
    if ($isOwner) {
        $teams = Team::find()
            ->where(['owner_id' => $userId])
            ->all();
    }

    return $this->render('index', [
        'totalExpenses'    => $totalExpenses,
        'monthlyExpenses' => $monthlyExpenses,
        'monthlyBudget'   => $monthlyBudget,
        'remaining'       => $remaining,

        'percentageUsed'  => $percentageUsed,
        'budgetAlert'     => $budgetAlert,
        'budgetAlertType' => $budgetAlertType,
        
        'categoryData'    => $categoryData,
        'trendLabels'     => array_column($trend, 'month'),
        'trendValues'     => array_column($trend, 'total'),

        'history' => $history,
        'teams'   => $teams,
        'scope'   => $scope,
        'isOwner' => $isOwner,
    ]);
}



public function actionHistory()
{
    $query = Expense::find()->where(['user_id' => Yii::$app->user->id]);

    $category = Yii::$app->request->get('category');
    $status = Yii::$app->request->get('status');
    $start = Yii::$app->request->get('start');
    $end = Yii::$app->request->get('end');
    $minAmount = Yii::$app->request->get('min');
    $maxAmount = Yii::$app->request->get('max');

    // CATEGORY FILTER
    if (!empty($category)) {
        $query->andWhere(['category' => $category]);
    }

    // STATUS FILTER
    if (!empty($status)) {
        $query->andWhere(['status' => $status]);
    }

    // DATE RANGE FILTER
    if (!empty($start)) {
        $query->andWhere(['>=', 'date', $start]);
    }
    if (!empty($end)) {
        $query->andWhere(['<=', 'date', $end]);
    }

    // AMOUNT RANGE FILTER
    if (!empty($minAmount)) {
        $query->andWhere(['>=', 'amount', $minAmount]);
    }
    if (!empty($maxAmount)) {
        $query->andWhere(['<=', 'amount', $maxAmount]);
    }

    $expenses = $query->orderBy(['date' => SORT_DESC])->all();

    return $this->render('history', [
        'expenses' => $expenses,
    ]);
}

    /**
     * Logs in a user.
     *
     * @return mixed
     */
    public function actionLogin()
{
    $this->layout = "blank";

    if (!Yii::$app->user->isGuest) {
        return $this->goHome();
    }

    $model = new LoginForm();

    if ($model->load(Yii::$app->request->post()) && $model->login()) {

        // Admin cannot login from frontend
        if (Yii::$app->user->identity->role === 'admin') {
            Yii::$app->user->logout();
            Yii::$app->session->setFlash('error', 'Admin cannot login from frontend.');
            return $this->refresh();
        }

        if (in_array(Yii::$app->user->identity->role, ['owner', 'member'])) {
     return $this->goHome();
}
        // Normal user login OK
        return $this->goBack();
    }

    $model->password = '';
    return $this->render('login', ['model' => $model]);
}


    /**
     * Logs out the current user.
     *
     * @return mixed
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return mixed
     */
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail(Yii::$app->params['adminEmail'])) {
                Yii::$app->session->setFlash('success', 'Thank you for contacting us. We will respond to you as soon as possible.');
            } else {
                Yii::$app->session->setFlash('error', 'There was an error sending your message.');
            }

            return $this->refresh();
        }

        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    /**
     * Displays about page.
     *
     * @return mixed
     */
    public function actionAbout()
    {
        return $this->render('about');
    }

    /**
     * Signs user up.
     *
     * @return mixed
     */
  public function actionSignup()
{
    $model = new SignupForm();

    if ($model->load(Yii::$app->request->post())) {

        // Signup and create user
        $user = $model->signup();

        if ($user instanceof \common\models\User) {
          Yii::$app->session->setFlash('success', '
            <strong>Account Created!</strong><br>
            Your account has been successfully created. 
            Please check your email and verify your account to continue.    
        ');

            return $this->redirect(['site/login']);
        }
    }

    $this->layout = 'blank';

    return $this->render('signup', [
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
     * Verify email address
     *
     * @param string $token
     * @throws BadRequestHttpException
     * @return yii\web\Response
     */
    public function actionVerifyEmail($token = null)
    {
        if ($token === null || trim($token) === '') {
            throw new BadRequestHttpException('Missing verification token.');
        }

        $user = User::findOne(['verification_token' => $token]);

        if (!$user) {
            Yii::$app->session->setFlash('error', 'Invalid or expired verification link.');
            return $this->render('verify-email');
        }

        // Already activated
        if ($user->status == User::STATUS_ACTIVE) {
            Yii::$app->session->setFlash('error', 'Invalid or expired verification link.');
            return $this->render('verify-email');
        }

        // SUCCESS
        $user->status = User::STATUS_ACTIVE;
        $user->verification_token = null;
        $user->save(false);

        Yii::$app->session->setFlash('success', 'Your email has been confirmed!');
         return $this->redirect(['site/login']);
    }



    /**
     * Resend verification email
     *
     * @return mixed
     */
    public function actionResendVerificationEmail()
    {
          $this->layout = 'blank';
        $model = new ResendVerificationEmailForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail()) {
                Yii::$app->session->setFlash('success', 'Check your email for further instructions.');
                return $this->goHome();
            }
            Yii::$app->session->setFlash('error', 'Sorry, we are unable to resend verification email for the provided email address.');
        }

        return $this->render('resendVerificationEmail', [
            'model' => $model
        ]);
    }
}
