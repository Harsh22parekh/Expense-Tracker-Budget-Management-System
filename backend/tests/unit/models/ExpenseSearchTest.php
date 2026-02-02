<?php

namespace backend\tests\unit\models;

use backend\models\ExpenseSearch;
use common\fixtures\UserFixture;
use common\fixtures\CategoryFixture;
use common\fixtures\ExpenseFixture;

class ExpenseSearchTest extends \Codeception\Test\Unit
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
            'expense' => [
                'class' => ExpenseFixture::class,
                'dataFile' => codecept_data_dir() . 'expense.php',
            ],
        ];
    }

    /* =============================
     * BASIC SEARCH
     * ============================= */

    public function testSearchReturnsAllExpenses()
    {
        $search = new ExpenseSearch();

        $provider = $search->search([]);

        $models = $provider->getModels();

        $this->assertCount(2, $models);
    }

    /* =============================
     * USERNAME FILTER
     * ============================= */

    public function testFilterByUsername()
    {
        $search = new ExpenseSearch();

        $provider = $search->search([
            'ExpenseSearch' => [
                'username' => 'admin',
            ],
        ]);

        $models = $provider->getModels();

        $this->assertCount(1, $models);
        $this->assertEquals(1, $models[0]->user_id);
    }

    /* =============================
     * ROLE FILTER
     * ============================= */

    public function testFilterByUserRole()
    {
        $search = new ExpenseSearch();

        $provider = $search->search([
            'ExpenseSearch' => [
                'role' => 'member',
            ],
        ]);

        $models = $provider->getModels();

        $this->assertCount(1, $models);
        $this->assertEquals(2, $models[0]->user_id);
    }

    /* =============================
     * CATEGORY NAME FILTER
     * ============================= */

    public function testFilterByCategoryName()
    {
        $search = new ExpenseSearch();

        $provider = $search->search([
            'ExpenseSearch' => [
                'category_name' => 'Food',
            ],
        ]);

        $models = $provider->getModels();

        $this->assertCount(1, $models);
        $this->assertEquals(1, $models[0]->category_id);
    }

    /* =============================
     * STATUS FILTER
     * ============================= */

    public function testFilterByStatus()
    {
        $search = new ExpenseSearch();

        $provider = $search->search([
            'ExpenseSearch' => [
                'status' => 'unpaid',
            ],
        ]);

        $models = $provider->getModels();

        $this->assertCount(1, $models);
        $this->assertEquals('unpaid', $models[0]->status);
    }

    /* =============================
     * PERSONAL EXPENSE FILTER
     * ============================= */

    public function testPersonalExpenseFilter()
    {
        $search = new ExpenseSearch();

        $provider = $search->search([
            'ExpenseSearch' => [
                'type' => 'personal',
            ],
        ]);

        $models = $provider->getModels();

        $this->assertCount(1, $models);
        $this->assertNull($models[0]->team_id);
    }

    /* =============================
     * TEAM EXPENSE FILTER
     * ============================= */

    public function testTeamExpenseFilter()
    {
        $search = new ExpenseSearch();

        $provider = $search->search([
            'ExpenseSearch' => [
                'type' => 'team',
            ],
        ]);

        $models = $provider->getModels();

        $this->assertCount(1, $models);
        $this->assertNotNull($models[0]->team_id);
    }
}
