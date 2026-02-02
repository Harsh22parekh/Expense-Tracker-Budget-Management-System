<?php

namespace common\tests\unit\models;

use common\models\TeamMember;
use common\models\User;
use common\models\Team;
use common\fixtures\UserFixture;
use common\fixtures\TeamFixture;
use yii\db\IntegrityException;

class TeamMemberTest extends \Codeception\Test\Unit
{
    protected $tester;

    public function _fixtures()
    {
        return [
            'user' => [
                'class' => UserFixture::class,
                'dataFile' => codecept_data_dir() . 'user.php',
            ],
            'team' => [
                'class' => TeamFixture::class,
                'dataFile' => codecept_data_dir() . 'team.php',
            ],
        ];
    }

    /* =============================
     * REQUIRED & BASIC VALIDATION
     * ============================= */

    public function testRequiredFields()
    {
        $model = new TeamMember();

        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('team_id', $model->errors);
        $this->assertArrayHasKey('userEmail', $model->errors);
    }

    public function testInvalidEmailFormat()
    {
        $model = new TeamMember([
            'team_id' => 1,
            'userEmail' => 'invalid-email',
        ]);

        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('userEmail', $model->errors);
    }

    /* =============================
     * CUSTOM EMAIL VALIDATOR
     * ============================= */

    public function testUnregisteredUserEmail()
    {
        $model = new TeamMember([
            'team_id' => 1,
            'userEmail' => 'unknown@test.com',
        ]);

        $this->assertFalse($model->validate());
        $this->assertStringContainsString(
            'not registered',
            $model->errors['userEmail'][0]
        );
    }

    public function testNonMemberRoleNotAllowed()
    {
        $model = new TeamMember([
            'team_id' => 1,
            'userEmail' => 'owner@test.com',
        ]);

        $this->assertFalse($model->validate());
        $this->assertStringContainsString(
            'Member role',
            $model->errors['userEmail'][0]
        );
    }


    public function testValidMemberEmailSetsUserId()
    {
        $model = new TeamMember([
            'team_id' => 1,
            'userEmail' => 'member@test.com',
            'role' => 'member',
        ]);

        $this->assertTrue($model->validate());
        $this->assertEquals(2, $model->user_id);
    }

    /* =============================
     * UNIQUE CONSTRAINT
     * ============================= */

    public function testDuplicateTeamMemberNotAllowed()
    {
        TeamMember::deleteAll();

        $member1 = new TeamMember([
            'team_id' => 1,
            'userEmail' => 'member@test.com',
            'role' => 'member',
        ]);
        $this->assertTrue($member1->save());

        $member2 = new TeamMember([
            'team_id' => 1,
            'userEmail' => 'member@test.com',
            'role' => 'member',
        ]);

        $this->assertFalse($member2->validate());
        $this->assertArrayHasKey('team_id', $member2->errors);
    }

    /* =============================
     * RELATIONS & AFTERFIND
     * ============================= */

    public function testRelationsAndAfterFind()
    {
        TeamMember::deleteAll();

        $member = new TeamMember([
            'team_id' => 1,
            'userEmail' => 'member@test.com',
            'role' => 'member',
        ]);

        $this->assertTrue($member->save());

        $member = TeamMember::findOne($member->id);

        $this->assertInstanceOf(Team::class, $member->getTeam()->one());
        $this->assertInstanceOf(User::class, $member->getUser()->one());
        $this->assertEquals('member@test.com', $member->userEmail);
    }
}
