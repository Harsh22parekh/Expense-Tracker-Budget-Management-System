<?php

namespace frontend\tests\unit\models;

use common\models\User;

class UserEmailChangeTest extends \Codeception\Test\Unit
{
    public function testGenerateVerificationToken()
    {
        $user = new User();
        $user->generateEmailVerificationToken();

        $this->assertNotEmpty($user->verification_token);
    }

    public function testUniqueEmailValidation()
    {
        $user1 = new User(['username' => 'user1', 'email' => 'unique1@mail.com']);
        $user1->save(false);

        $user2 = new User(['username' => 'user2', 'email' => 'unique1@mail.com']);

        $this->assertFalse($user2->save());
    }




    public function testTokenContainsTimestamp()
    {
        $user = new User();
        $user->generateEmailVerificationToken();

        $this->assertStringContainsString('_', $user->verification_token);
    }
}
