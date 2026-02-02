<?php

namespace backend\tests\unit\models;

use backend\models\TeamSearch;
use common\fixtures\UserFixture;
use common\fixtures\TeamFixture;

class TeamSearchTest extends \Codeception\Test\Unit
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
     * BASIC SEARCH
     * ============================= */

    public function testSearchReturnsAllTeams()
    {
        $search = new TeamSearch();

        $provider = $search->search([]);

        $models = $provider->getModels();

        $this->assertCount(2, $models);
    }

    /* =============================
     * TEAM NAME FILTER
     * ============================= */

    public function testFilterByTeamName()
    {
        $search = new TeamSearch();

        $provider = $search->search([
            'TeamSearch' => [
                'name' => 'Alpha',
            ],
        ]);

        $models = $provider->getModels();

        $this->assertCount(1, $models);
        $this->assertEquals('Alpha Team', $models[0]->name);
    }

    /* =============================
     * DESCRIPTION FILTER
     * ============================= */

    public function testFilterByDescription()
    {
        $search = new TeamSearch();

        $provider = $search->search([
            'TeamSearch' => [
                'description' => 'Secondary',
            ],
        ]);

        $models = $provider->getModels();

        $this->assertCount(1, $models);
        $this->assertEquals('Beta Team', $models[0]->name);
    }

    /* =============================
     * OWNER NAME FILTER
     * ============================= */

    public function testFilterByOwnerName()
    {
        $search = new TeamSearch();

        $provider = $search->search([
            'TeamSearch' => [
                'ownerName' => 'admin',
            ],
        ]);

        $models = $provider->getModels();

        // admin owns both teams
        $this->assertCount(2, $models);

        foreach ($models as $model) {
            $this->assertEquals(1, $model->owner_id);
        }
    }

    /* =============================
     * CREATED DATE FILTER
     * ============================= */

    public function testFilterByCreatedDate()
    {
        $search = new TeamSearch();

        $provider = $search->search([
            'TeamSearch' => [
                'created_at' => '2025-01-10',
            ],
        ]);

        $models = $provider->getModels();

        $this->assertCount(1, $models);
        $this->assertEquals('Alpha Team', $models[0]->name);
    }
}
