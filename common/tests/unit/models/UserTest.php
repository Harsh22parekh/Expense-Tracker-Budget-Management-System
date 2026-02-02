<?php

namespace common\tests\unit\models;

use common\models\User;
use common\models\TeamMember;
use Yii;
use common\fixtures\UserFixture;
use common\fixtures\TeamMemberFixture;

class UserTest extends \Codeception\Test\Unit
{
    public function _fixtures()
    {
        return [
            'user' => [
                'class' => UserFixture::class,
                'dataFile' => codecept_data_dir() . 'user.php',
            ],
            'teamMember' => [
                'class' => TeamMemberFixture::class,
                'dataFile' => codecept_data_dir() . 'team_member.php',
            ],
        ];
    }

    /**  findIdentity only returns ACTIVE user */
    public function testFindIdentityActiveUser()
    {
        $user = User::findIdentity(1);

        $this->assertInstanceOf(User::class, $user);
        $this->assertEquals(User::STATUS_ACTIVE, $user->status);
    }

    /**  inactive user should not be returned */
    public function testFindIdentityInactiveUser()
    {
        $user = User::findOne(1);
        $user->status = User::STATUS_INACTIVE;
        $user->save(false);

        $identity = User::findIdentity(1);
        $this->assertNull($identity);
    }

    /**  validate password */
    public function testValidatePassword()
    {
        $user = User::findOne(1);

        $this->assertTrue($user->validatePassword('password_0'));
        $this->assertFalse($user->validatePassword('wrong-password'));
    }

    /**  find by username */
    public function testFindByUsername()
    {
        $user = User::findByUsername('bayer.hudson');

        $this->assertInstanceOf(User::class, $user);
        $this->assertEquals('bayer.hudson', $user->username);
    }

    /**  role helper methods */
    public function testUserRoles()
    {
        $owner = User::findOne(1);
        $member = User::findOne(2);

        $this->assertTrue($owner->isOwner());
        $this->assertFalse($owner->isMember());

        $this->assertTrue($member->isMember());
        $this->assertFalse($member->isOwner());
    }

    /**  password is hashed in beforeSave */
    public function testPasswordHashingOnSave()
    {
        $user = new User();
        $user->username = 'test.user';
        $user->email = 'test@demo.com';
        $user->password = 'secret123';
        $user->status = User::STATUS_ACTIVE;

        $this->assertTrue($user->save());

        $this->assertNotEmpty($user->password_hash);
        $this->assertTrue(
            Yii::$app->security->validatePassword('secret123', $user->password_hash)
        );
    }

    /**  belongsToTeam() */
    public function testBelongsToTeam()
    {
        $member = User::findOne(2);

        $this->assertTrue($member->belongsToTeam());
    }
}
