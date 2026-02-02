<?php

namespace backend\tests\unit\models;

use backend\models\ResetPasswordForm;
use common\fixtures\UserFixture;
use common\models\User;
use yii\base\InvalidArgumentException;
use Yii;

class ResetPasswordFormTest extends \Codeception\Test\Unit
{
    protected $tester;
    private string $validToken;

    protected function _before()
    {
        parent::_before();

        Yii::$app->params['user.passwordResetTokenExpire'] = 3600;
        Yii::$app->params['user.passwordMinLength'] = 6;

        $this->validToken = User::findOne(1)->password_reset_token;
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

    public function testEmptyTokenThrowsException()
    {
        $this->expectException(InvalidArgumentException::class);
        new ResetPasswordForm('');
    }

    public function testInvalidTokenThrowsException()
    {
        $this->expectException(InvalidArgumentException::class);
        new ResetPasswordForm('invalid-token_123');
    }

    public function testPasswordIsRequired()
    {
        $model = new ResetPasswordForm($this->validToken);
        $model->password = '';

        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('password', $model->errors);
    }

    public function testPasswordTooShort()
    {
        $model = new ResetPasswordForm($this->validToken);
        $model->password = '123';

        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('password', $model->errors);
    }

    public function testResetPasswordSuccess()
    {
        $model = new ResetPasswordForm($this->validToken);
        $model->password = 'newpassword123';

        $this->assertTrue($model->validate());
        $this->assertTrue($model->resetPassword());

        $user = User::findOne(1);

        $this->assertNull($user->password_reset_token);
        $this->assertTrue(
            Yii::$app->security->validatePassword(
                'newpassword123',
                $user->password_hash
            )
        );
    }
}
