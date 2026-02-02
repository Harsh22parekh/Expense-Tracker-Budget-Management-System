<?php

namespace backend\tests\functional;

use backend\tests\FunctionalTester;
use common\fixtures\UserFixture;

class LoginCest
{
    public function _fixtures()
    {
        return [
            'user' => [
                'class' => UserFixture::class,
                'dataFile' => codecept_data_dir() . 'user.php',
            ],
        ];
    }

    public function loginUser(FunctionalTester $I)
    {
        // open backend login page
        $I->amOnRoute('/site/login');

        // fill login form
        $I->fillField('LoginForm[username]', 'admin');
        $I->fillField('LoginForm[password]', 'oldpassword');

        // submit
        $I->click('login-button');

        // assertions
        $I->see('Total Users');
        $I->see('Total Expenses');
        $I->see('Monthly Expense Trend');
        $I->dontSee('Login');       
    }
}
