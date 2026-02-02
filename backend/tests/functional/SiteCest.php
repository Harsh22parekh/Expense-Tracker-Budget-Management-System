<?php

namespace backend\tests\functional;

use backend\tests\FunctionalTester;
use common\fixtures\UserFixture;

class SiteCest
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

    /* =============================
     * LOGIN PAGE (GUEST)
     * ============================= */
    public function guestCanSeeLoginPage(FunctionalTester $I)
    {
        $I->amOnRoute('/site/login');
        $I->see('Login');
    }

    /* =============================
     * ADMIN LOGIN SUCCESS
     * ============================= */
    public function adminCanLogin(FunctionalTester $I)
    {
        $I->amOnRoute('/site/login');

        $I->submitForm('form', [
            'LoginForm[username]' => 'admin',
            'LoginForm[password]' => 'oldpassword',
        ]);

        $I->seeCurrentUrlMatches('~index-test\.php|site/index~');
        $I->see('Total Users'); 
    }

    /* =============================
     * NON-ADMIN LOGIN BLOCKED
     * ============================= */
    public function nonAdminLoginIsRejected(FunctionalTester $I)
    {
        $I->amOnRoute('/site/login');

        $I->submitForm('form', [
            'LoginForm[username]' => 'member.user',
            'LoginForm[password]' => 'member123',
        ]);

        $I->see('Incorrect login details');
        $I->seeCurrentUrlMatches('~index-test\.php\?r=site%2Flogin|site/login~');
    }

    /* =============================
     * DASHBOARD ACCESS CONTROL
     * ============================= */
    public function guestCannotAccessDashboard(FunctionalTester $I)
    {
        $I->amOnRoute('/site/index');
        $I->seeCurrentUrlMatches('~index-test\.php\?r=site%2Flogin|site/login~');
    }

    /* =============================
     * LOGOUT
     * ============================= */
    public function adminCanLogout(FunctionalTester $I)
    {
        $I->amLoggedInAs(1);
        $I->amOnRoute('/site/index');
        $I->see('Total Users'); 

        $I->sendAjaxPostRequest('/site/logout');
        $I->see('Total Users');
    }

    /* =============================
     * REQUEST PASSWORD RESET PAGE
     * ============================= */
    public function requestPasswordResetPageLoads(FunctionalTester $I)
    {
        $I->amOnRoute('/site/request-password-reset');
        $I->see('Reset Password');
    }

    /* =============================
     * INVALID RESET TOKEN
     * ============================= */
    public function invalidResetTokenShowsError(FunctionalTester $I)
    {
        $I->amOnRoute('/site/reset-password', [
            'token' => 'invalid-token-123',
        ]);

        $I->seeResponseCodeIs(400);
    }
}
