<?php

namespace backend\tests\unit\models;

use backend\models\TeamMemberSearch;
use common\fixtures\UserFixture;
use common\fixtures\TeamFixture;
use common\fixtures\TeamMemberFixture;

class TeamMemberSearchTest extends \Codeception\Test\Unit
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
            'team_member' => [
                'class' => TeamMemberFixture::class,
                'dataFile' => codecept_data_dir() . 'team_member.php',
            ],
        ];
    }

    /* =============================
     * BASIC SEARCH
     * ============================= */

    public function testSearchReturnsAllTeamMembers()
    {
        $search = new TeamMemberSearch();

        $provider = $search->search([]);

        $models = $provider->getModels();

        $this->assertCount(2, $models);
    }

    /* =============================
     * TEAM NAME FILTER
     * ============================= */

    public function testFilterByTeamName()
    {
        $search = new TeamMemberSearch();

        $provider = $search->search([
            'TeamMemberSearch' => [
                'teamName' => 'Alpha',
            ],
        ]);

        $models = $provider->getModels();

        $this->assertCount(2, $models);

        foreach ($models as $model) {
            $this->assertEquals(1, $model->team_id);
        }
    }

    /* =============================
     * MEMBER NAME FILTER
     * ============================= */

    public function testFilterByMemberName()
    {
        $search = new TeamMemberSearch();

        $provider = $search->search([
            'TeamMemberSearch' => [
                'memberName' => 'member',
            ],
        ]);

        $models = $provider->getModels();

        $this->assertCount(1, $models);
        $this->assertEquals(2, $models[0]->user_id);
    }

    /* =============================
     * EMAIL FILTER
     * ============================= */

    public function testFilterByEmail()
    {
        $search = new TeamMemberSearch();

        $provider = $search->search([
            'TeamMemberSearch' => [
                'email' => 'member@test.com',
            ],
        ]);

        $models = $provider->getModels();

        $this->assertCount(1, $models);
        $this->assertEquals(2, $models[0]->user_id);
    }

    /* =============================
     * ROLE FILTER
     * ============================= */

    public function testFilterByRole()
    {
        $search = new TeamMemberSearch();

        $provider = $search->search([
            'TeamMemberSearch' => [
                'role' => 'owner',
            ],
        ]);

        $models = $provider->getModels();

        $this->assertCount(1, $models);
        $this->assertEquals('owner', $models[0]->role);
    }
}
