<?php

namespace backend\tests\unit\models;

use Codeception\Test\Unit;
use backend\models\UserSearch;
use common\fixtures\UserFixture;
use yii\data\ActiveDataProvider;

class UserSearchTest extends Unit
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

    /**  Test: search without filters */
    public function testSearchWithoutFilters()
    {
        $searchModel = new UserSearch();

        $dataProvider = $searchModel->search([]);

        $this->assertInstanceOf(ActiveDataProvider::class, $dataProvider);
        $this->assertGreaterThan(0, $dataProvider->getTotalCount());
    }

    /** Test: search only owners */
    public function testSearchByOwnerRole()
    {
        $searchModel = new UserSearch();

        $dataProvider = $searchModel->search([
            'UserSearch' => [
                'role' => 'owner',
            ],
        ]);

        $models = $dataProvider->getModels();

        $this->assertNotEmpty($models);

        foreach ($models as $user) {
            $this->assertEquals('owner', $user->role);
        }
    }

    /** Test: search by username */
    public function testSearchByUsername()
    {
        $searchModel = new UserSearch();

        $dataProvider = $searchModel->search([
            'UserSearch' => [
                'username' => 'admin',
            ],
        ]);

        foreach ($dataProvider->getModels() as $user) {
            $this->assertStringContainsString('admin', $user->username);
        }
    }

    /** Test: default sorting (id DESC) */
    public function testDefaultSorting()
    {
        $searchModel = new UserSearch();

        $dataProvider = $searchModel->search([]);
        $models = $dataProvider->getModels();

        if (count($models) > 1) {
            $this->assertGreaterThanOrEqual(
                $models[1]->id,
                $models[0]->id
            );
        }
    }

    /** Test: pagination page size */
    public function testPagination()
    {
        $searchModel = new UserSearch();

        $dataProvider = $searchModel->search([]);

        $this->assertEquals(10, $dataProvider->pagination->pageSize);
    }

    /** Test: invalid params should not break search */
    public function testInvalidParams()
    {
        $searchModel = new UserSearch();

        $dataProvider = $searchModel->search([
            'UserSearch' => [
                'id' => 'invalid-id',
            ],
        ]);

        $this->assertInstanceOf(ActiveDataProvider::class, $dataProvider);
    }
}
