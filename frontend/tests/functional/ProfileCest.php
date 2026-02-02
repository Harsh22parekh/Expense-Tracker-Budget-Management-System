<?php

namespace frontend\tests\functional;

use frontend\tests\FunctionalTester;
use common\fixtures\UserFixture;
use common\models\User;
use Symfony\Component\Mime\Exception\RfcComplianceException;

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

    protected function login(FunctionalTester $I)
    {
        /** @var User $user */
        $user = User::findOne(['username' => 'test.test']);

        // Direct login (no redirect, no dashboard)
        $I->amLoggedInAs($user->id);

        $I->amOnPage('/profile/index');
        $I->see('My Profile');
    }

    /** Profile page opens */
    public function openProfilePage(FunctionalTester $I)
    {
        $this->login($I);
        $I->see('My Profile');
    }

    /** Update username only */
    public function updateUsernameOnly(FunctionalTester $I)
    {
        $this->login($I);

        $I->submitForm('#profile-form', [
            'User[username]' => 'updatedusername',
            'User[email]'    => 'test@mail.com',
        ]);

        $I->see('Profile updated successfully.');
    }

    /** Duplicate email should fail */
    public function duplicateEmailCheck(FunctionalTester $I)
    {
        $this->login($I);

        $I->submitForm('#profile-form', [
            'User[username]' => 'test.test',
            'User[email]'    => 'reset@mail.com', // exists in fixture
        ]);

        $I->see('This email is already used by another account.');
    }

    /** Invalid email format */
    public function invalidEmailFormat(FunctionalTester $I)
    {
        $this->login($I);

        $I->expectThrowable(
            RfcComplianceException::class,
            function () use ($I) {
                $I->submitForm('#profile-form', [
                    'User[username]' => 'test.test',
                    'User[email]'    => 'wrong-email',
                ]);
            }
        );
    }


    /** Delete image when no image exists */
    public function deleteImageWithoutImage(FunctionalTester $I)
    {
        $this->login($I);

        $I->amOnPage('/profile/delete-image');
        $I->see('No profile picture to delete.');
    }
}
