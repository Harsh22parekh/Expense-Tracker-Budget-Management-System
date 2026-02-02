<?php
namespace frontend\modules\api\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use common\models\LoginForm;
use frontend\models\SignupForm;

class AuthController extends Controller
{
    public $enableCsrfValidation = false;
    public function behaviors()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        return parent::behaviors();
    }

    // POST /auth/auth/login
    public function actionLogin()
    {
        $model = new LoginForm();

        $model->load(Yii::$app->request->post(), '');

        if ($model->login()) {
            return [
                'status' => true,
                'message' => 'Login successful',
                'user' => [
                    'id' => Yii::$app->user->id,
                    'username' => Yii::$app->user->identity->username,
                    'email' => Yii::$app->user->identity->email,
                ]
            ];
        }

        return [
            'status' => false,
            'errors' => $model->errors,
        ];
    }

    // POST /auth/auth/register
    public function actionRegister()
    {
        $model = new SignupForm();
        $model->load(Yii::$app->request->post(), '');

        if ($user = $model->signup()) {
            return [
                'status' => true,
                'message' => 'Account created successfully'
            ];
        }

        return [
            'status' => false,
            'errors' => $model->errors,
        ];
    }

    // GET /auth/auth/profile
    public function actionProfile()
    {
        if (Yii::$app->user->isGuest) {
            return [
                'status' => false,
                'message' => 'Unauthorized'
            ];
        }

        $user = Yii::$app->user->identity;

        return [
            'status' => true,
            'data' => [
                'id' => $user->id,
                'username' => $user->username,
                'email' => $user->email,
            ]
        ];
    }
}
