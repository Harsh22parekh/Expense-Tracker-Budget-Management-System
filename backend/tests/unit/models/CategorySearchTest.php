<?php

namespace backend\tests\unit\models;

use backend\models\CategorySearch;
use common\fixtures\UserFixture;
use common\fixtures\CategoryFixture;

class CategorySearchTest extends \Codeception\Test\Unit
{
    protected $tester;

    public function _fixtures()
    {
        return [
            'user' => [
                'class' => UserFixture::class,
                'dataFile' => codecept_data_dir() . 'user.php',
            ],
            'category' => [
                'class' => CategoryFixture::class,
                'dataFile' => codecept_data_dir() . 'category.php',
            ],
        ];
    }

    /* =============================
     * BASIC SEARCH
     * ============================= */

    public function testSearchReturnsAllCategories()
    {
        $search = new CategorySearch();

        $provider = $search->search([]);

        $models = $provider->getModels();

        $this->assertCount(2, $models);
    }

    /* =============================
     * NAME FILTER
     * ============================= */

    public function testFilterByCategoryName()
    {
        $search = new CategorySearch();

        $provider = $search->search([
            'CategorySearch' => [
                'name' => 'Food',
            ],
        ]);

        $models = $provider->getModels();

        $this->assertCount(1, $models);
        $this->assertEquals('Food', $models[0]->name);
    }

    /* =============================
     * OWNER NAME FILTER
     * ============================= */

    public function testFilterByOwnerName()
    {
        $search = new CategorySearch();

        $provider = $search->search([
            'CategorySearch' => [
                'ownerName' => 'admin',
            ],
        ]);

        $models = $provider->getModels();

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
        $search = new CategorySearch();

        $provider = $search->search([
            'CategorySearch' => [
                'created_at' => '2025-01-10',
            ],
        ]);

        $models = $provider->getModels();

        $this->assertCount(2, $models);
    }

    /* =============================
     * SORT BY OWNER NAME
     * ============================= */

    public function testSortByOwnerNameAsc()
    {
        $search = new CategorySearch();

        $provider = $search->search([]);
        $provider->sort->defaultOrder = ['ownerName' => SORT_ASC];

        $models = $provider->getModels();

        // backend has only one owner: admin (id = 1)
        $this->assertCount(2, $models);

        foreach ($models as $model) {
            $this->assertEquals(1, $model->owner_id);
        }
    }

}
