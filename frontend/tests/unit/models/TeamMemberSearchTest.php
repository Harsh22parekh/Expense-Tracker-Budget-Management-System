<?php

namespace frontend\tests\unit\models;

use Codeception\Test\Unit;
use frontend\models\TeamMemberSearch;
use common\models\User;
use common\fixtures\UserFixture;
use common\fixtures\TeamFixture;
use common\fixtures\TeamMemberFixture;
use Yii;

class TeamMemberSearchTest extends Unit
{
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
            'teamMember' => [
                'class' => TeamMemberFixture::class,
                'dataFile' => codecept_data_dir() . 'team_member.php',
            ],
        ];
    }

    protected function loginAs($username)
    {
        $user = User::findOne(['username' => $username]);
        Yii::$app->user->setIdentity($user);
    }

    /**  Owner should see only own team members */
    public function testOwnerTeamMembersOnly()
    {
        $this->loginAs('test.test'); // owner

        $searchModel = new TeamMemberSearch();
        $dataProvider = $searchModel->search([]);

        $models = $dataProvider->getModels();
        $this->assertNotEmpty($models);

        foreach ($models as $member) {
            $this->assertEquals(
                Yii::$app->user->id,
                $member->team->owner_id
            );
        }
    }

    /**  Filter by username */
    public function testSearchByUserName()
    {
        $this->loginAs('test.test');

        $searchModel = new TeamMemberSearch();
        $dataProvider = $searchModel->search([
            'TeamMemberSearch' => [
                'userName' => 'member.user',
            ],
        ]);

        foreach ($dataProvider->getModels() as $member) {
            $this->assertStringContainsString(
                'member.user',
                $member->user->username
            );
        }
    }

    /**  Filter by user email */
    public function testSearchByUserEmail()
    {
        $this->loginAs('test.test');

        $searchModel = new TeamMemberSearch();
        $dataProvider = $searchModel->search([
            'TeamMemberSearch' => [
                'userEmail' => 'member@mail.com',
            ],
        ]);

        foreach ($dataProvider->getModels() as $member) {
            $this->assertStringContainsString(
                'member@mail.com',
                $member->user->email
            );
        }
    }

    /**  Filter by team name */
    public function testSearchByTeamName()
    {
        $this->loginAs('test.test');

        $searchModel = new TeamMemberSearch();
        $dataProvider = $searchModel->search([
            'TeamMemberSearch' => [
                'teamName' => 'My Team',
            ],
        ]);

        foreach ($dataProvider->getModels() as $member) {
            $this->assertEquals(
                'My Team',
                $member->team->name
            );
        }
    }

    /**  Filter by role */
    public function testSearchByRole()
    {
        $this->loginAs('test.test');

        $searchModel = new TeamMemberSearch();
        $dataProvider = $searchModel->search([
            'TeamMemberSearch' => [
                'role' => 'member',
            ],
        ]);

        foreach ($dataProvider->getModels() as $member) {
            $this->assertEquals('member', $member->role);
        }
    }

    /**  Invalid params should not crash */
    public function testInvalidParams()
    {
        $this->loginAs('test.test');

        $searchModel = new TeamMemberSearch();
        $dataProvider = $searchModel->search([
            'TeamMemberSearch' => [
                'created_at' => 'invalid',
            ],
        ]);

        $this->assertNotNull($dataProvider);
    }
}
