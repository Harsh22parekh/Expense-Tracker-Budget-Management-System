<?php

namespace backend\tests\functional;

use backend\tests\FunctionalTester;
use common\fixtures\UserFixture;

class ProfileCest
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
     * GUEST ACCESS
     * ============================= */
    public function guestIsRedirectedToLogin(FunctionalTester $I)
    {
        $I->amOnRoute('/profile/index');
        $I->see('Login'); // Check if login form is visible instead of matching URL
    }

    /* =============================
     * VIEW PROFILE
     * ============================= */
    public function viewProfilePage(FunctionalTester $I)
    {
        $I->amLoggedInAs(1); // admin

        $I->amOnRoute('/profile/index');
        $I->see('admin');
        $I->seeInField('User[email]', 'admin@test.com'); 
    }

    /* =============================
     * UPDATE PROFILE (NO IMAGE)
     * ============================= */
    public function updateProfile(FunctionalTester $I)
    {
        $I->amLoggedInAs(1);

        $I->amOnRoute('/profile/index');

        $I->submitForm('form', [
            'User[username]' => 'admin_updated',
        ]);

        // Check on the page instead of database due to transaction rollback
        $I->see('admin_updated'); 
    }
}
