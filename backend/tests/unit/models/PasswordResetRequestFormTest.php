<?php

namespace backend\tests\unit\models;

use backend\models\PasswordResetRequestForm;
use common\fixtures\UserFixture;
use common\models\User;
use Yii;

class PasswordResetRequestFormTest extends \Codeception\Test\Unit
{
    protected $tester;

    protected function _before()
    {
        parent::_before();

        // required params
        Yii::$app->params['supportEmail'] = 'support@test.com';
        Yii::$app->params['user.passwordResetTokenExpire'] = 3600;
    }

    public function _fixtures()
    {
        return [
            'user' => [
                'class' => UserFixture::class,
                'dataFile' => codecept_data_dir() . 'user.php',
            ],
        ];
    }

    /* =============================
     * VALIDATION TESTS
     * ============================= */

    public function testEmailIsRequired()
    {
        $model = new PasswordResetRequestForm();

        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('email', $model->errors);
    }

    public function testInvalidEmailFormat()
    {
        $model = new PasswordResetRequestForm([
            'email' => 'not-an-email',
        ]);

        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('email', $model->errors);
    }

    public function testEmailNotExists()
    {
        $model = new PasswordResetRequestForm([
            'email' => 'unknown@test.com',
        ]);

        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('email', $model->errors);
    }

    /* =============================
     * EMAIL SEND LOGIC
     * ============================= */

    public function testSendEmailSuccess()
    {
        $model = new PasswordResetRequestForm([
            'email' => 'admin@test.com',
        ]);

        $this->assertTrue($model->validate());
        $this->assertTrue($model->sendEmail());

        $user = User::findOne(['email' => 'admin@test.com']);

        // token must be generated
        $this->assertNotNull($user->password_reset_token);

        // token should be valid
        $this->assertTrue(
            User::isPasswordResetTokenValid($user->password_reset_token)
        );
    }

    public function testSendEmailReturnsFalseIfUserNotFound()
    {
        $model = new PasswordResetRequestForm([
            'email' => 'missing@test.com',
        ]);

        $this->assertFalse($model->sendEmail());
    }
}
