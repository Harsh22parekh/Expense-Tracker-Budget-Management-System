<?php

namespace frontend\tests\functional;

use common\fixtures\UserFixture;
use common\models\User;
use frontend\tests\FunctionalTester;
use yii\web\BadRequestHttpException;

class VerifyEmailCest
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

    public function checkEmptyToken(FunctionalTester $I)
    {
        $I->amOnPage('/site/verify-email?token=');
        $I->see('Missing verification token.');
    }

    public function checkInvalidToken(FunctionalTester $I)
    {
        $I->amOnPage('/site/verify-email?token=wrong_token');
        $I->see('Invalid or expired verification link.');
    }

    public function checkNoToken(FunctionalTester $I)
    {
        $I->amOnPage('/site/verify-email');
        $I->see('Missing verification token.');
    }


    public function checkAlreadyActivatedToken(FunctionalTester $I)
    {
        $I->amOnPage('/site/verify-email?token=already_used_token_1548675330');
        $I->see('Invalid or expired verification link.');
    }

    public function checkSuccessVerification(FunctionalTester $I)
    {
        $I->amOnPage('/site/verify-email?token=4ch0qbfhvWwkcuWqjN8SWRq72SOw1KYT_1548675330');

        $I->see('Login');

        $I->seeRecord(User::class, [
            'username' => 'test.test',
            'email' => 'test@mail.com',
            'status' => User::STATUS_ACTIVE,
        ]);
    }
}
