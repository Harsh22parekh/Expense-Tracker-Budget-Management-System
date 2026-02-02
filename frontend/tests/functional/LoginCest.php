<?php

namespace frontend\tests\functional;

use frontend\tests\FunctionalTester;
use common\fixtures\UserFixture;

class LoginCest
{
    public function _fixtures()
    {
        return [
            'user' => [
                'class' => UserFixture::class,
                'dataFile' => codecept_data_dir() . 'login_data.php',
            ],
        ];
    }

    public function _before(FunctionalTester $I)
    {
        $I->amOnPage('/site/login');
    }

    protected function formParams($login, $password)
    {
        return [
            'LoginForm[username]' => $login,
            'LoginForm[password]' => $password,
        ];
    }

    public function checkEmpty(FunctionalTester $I)
    {
        $I->submitForm('#login-form', $this->formParams('', ''));
        $I->seeValidationError('Username cannot be blank.');
        $I->seeValidationError('Password cannot be blank.');
    }

    public function checkWrongPassword(FunctionalTester $I)
    {
        // admin01 exists but password is different
        $I->submitForm('#login-form', $this->formParams('admin01', 'wrong'));
        $I->seeValidationError('Incorrect username or password.');
    }

    public function checkInactiveAccount(FunctionalTester $I)
    {
        // test01 exists but status = INACTIVE
        $I->submitForm('#login-form', $this->formParams('test01', 'Test1234'));
        $I->seeValidationError('Incorrect username or password');
    }

public function checkValidLogin(FunctionalTester $I)
{
    $I->submitForm('#login-form', $this->formParams('erau01', 'Test1234'));
    $I->seeLink('Logout');
}



}
