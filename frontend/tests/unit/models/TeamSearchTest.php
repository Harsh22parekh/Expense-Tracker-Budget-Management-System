<?php

namespace frontend\tests\unit\models;

use Codeception\Test\Unit;
use frontend\models\TeamSearch;
use common\models\User;
use common\fixtures\UserFixture;
use common\fixtures\TeamFixture;
use Yii;

class TeamSearchTest extends Unit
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
        ];
    }

    protected function loginAs($username)
    {
        $user = User::findOne(['username' => $username]);
        Yii::$app->user->setIdentity($user);
    }

    /**  Owner sees only own teams */
    public function testOwnerSeesOnlyOwnTeams()
    {
        $this->loginAs('test.test'); // owner id = 3

        $searchModel = new TeamSearch();
        $dataProvider = $searchModel->search([]);

        $models = $dataProvider->getModels();
        $this->assertNotEmpty($models);

        foreach ($models as $team) {
            $this->assertEquals(
                Yii::$app->user->id,
                $team->owner_id
            );
        }
    }

    /**  Search by team name */
    public function testSearchByName()
    {
        $this->loginAs('test.test');

        $searchModel = new TeamSearch();
        $dataProvider = $searchModel->search([
            'TeamSearch' => [
                'name' => 'My Team',
            ],
        ]);

        foreach ($dataProvider->getModels() as $team) {
            $this->assertStringContainsString(
                'My Team',
                $team->name
            );
        }
    }

    /**  Search by description */
    public function testSearchByDescription()
    {
        $this->loginAs('test.test');

        $searchModel = new TeamSearch();
        $dataProvider = $searchModel->search([
            'TeamSearch' => [
                'description' => 'Main',
            ],
        ]);

        foreach ($dataProvider->getModels() as $team) {
            $this->assertStringContainsString(
                'Main',
                $team->description
            );
        }
    }

    /**  Invalid params should not crash */
    public function testInvalidParams()
    {
        $this->loginAs('test.test');

        $searchModel = new TeamSearch();
        $dataProvider = $searchModel->search([
            'TeamSearch' => [
                'id' => 'invalid',
            ],
        ]);

        $this->assertNotNull($dataProvider);
    }
}
