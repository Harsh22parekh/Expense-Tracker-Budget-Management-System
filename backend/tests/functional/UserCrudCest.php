<?php

namespace backend\tests\functional;

use backend\tests\FunctionalTester;
use common\fixtures\UserFixture;

class UserCrudCest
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
     * INDEX
     * ============================= */
    public function viewUserIndex(FunctionalTester $I)
    {
        $I->amLoggedInAs(1);

        $I->amOnRoute('/user/index');
        $I->see('Users');
        $I->see('admin');
    }

    /* =============================
     * VIEW
     * ============================= */
    public function viewSingleUser(FunctionalTester $I)
    {
        $I->amLoggedInAs(1);

        $I->amOnRoute('/user/view', ['id' => 1]);
        $I->see('User');
        $I->see('admin@test.com');
    }

    /* =============================
     * CREATE
     * ============================= */
    public function createUser(FunctionalTester $I)
    {
        $I->amLoggedInAs(1);

        $I->amOnRoute('/user/create');

        $I->submitForm('form', [
            'User[username]' => 'new.user',
            'User[email]'    => 'newuser@test.com',
            'User[password]' => 'password123',
            'User[role]'     => 'member',
            'User[status]'   => 10,
        ]);
        $I->see('User Details'); 
        $I->see('new.user'); 
    }

    /* =============================
     * UPDATE
     * ============================= */
    public function updateUser(FunctionalTester $I)
    {
        $I->amLoggedInAs(1);

        $I->amOnRoute('/user/update', ['id' => 1]);
        $I->submitForm('form', [
            'User[username]' => 'admin.updated',
        ]);
        $I->see('User Details'); 
        $I->see('admin.updated'); 
    }

    /* =============================
     * DELETE
     * ============================= */
    public function deleteUser(FunctionalTester $I)
    {
        $I->amLoggedInAs(1);

        // Navigate to the user index first to ensure it exists
        $I->amOnRoute('/user/index');
        $I->see('member.user'); 

        // Use sendAjaxPostRequest to send the delete request
        $I->sendAjaxPostRequest('/user/delete', ['id' => 2]);
        $I->amOnRoute('/user/index');
        $I->see('Users'); 
    }
}
