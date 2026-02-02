<?php

namespace common\tests\unit\models;

use common\models\BudgetSearch1;
use common\fixtures\UserFixture;
use common\fixtures\CategoryFixture;
use common\fixtures\TeamFixture;
use common\fixtures\BudgetFixture;

class BudgetSearch1Test extends \Codeception\Test\Unit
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
            'team' => [
                'class' => TeamFixture::class,
                'dataFile' => codecept_data_dir() . 'team.php',
            ],
            'budget' => [
                'class' => BudgetFixture::class,
                'dataFile' => codecept_data_dir() . 'budget.php',
            ],
        ];
    }

    /* =============================
     * BASIC ADMIN SEARCH
     * ============================= */

    public function testAdminSearchReturnsAllBudgets()
    {
        $search = new BudgetSearch1();

        $provider = $search->search([]);

        $models = $provider->getModels();

        $this->assertCount(2, $models);
    }

    /* =============================
     * CATEGORY FILTER
     * ============================= */

    public function testFilterByCategoryName()
    {
        $search = new BudgetSearch1();

        $provider = $search->search([
            'BudgetSearch1' => [
                'category_name' => 'Food',
            ],
        ]);

        $models = $provider->getModels();

        $this->assertCount(1, $models);
        $this->assertEquals(1, $models[0]->category_id);
    }

    /* =============================
     * OWNER FILTER
     * ============================= */

    public function testFilterByOwnerName()
    {
        $search = new BudgetSearch1();

        $provider = $search->search([
            'BudgetSearch1' => [
                'owner_name' => 'bayer',
            ],
        ]);

        $models = $provider->getModels();

        // Expect 2 records (both belong to same owner)
        $this->assertCount(2, $models);

        // Ensure all results belong to same owner
        foreach ($models as $model) {
            $this->assertEquals(1, $model->owner_id);
        }
    }

    /* =============================
     * BUDGET TYPE FILTER
     * ============================= */

    public function testPersonalBudgetFilter()
    {
        $search = new BudgetSearch1();

        $provider = $search->search([
            'BudgetSearch1' => [
                'budget_type' => 'personal',
            ],
        ]);

        $models = $provider->getModels();

        $this->assertCount(1, $models);
        $this->assertNull($models[0]->team_id);
    }

    public function testTeamBudgetFilter()
    {
        $search = new BudgetSearch1();

        $provider = $search->search([
            'BudgetSearch1' => [
                'budget_type' => 'team',
            ],
        ]);

        $models = $provider->getModels();

        $this->assertCount(1, $models);
        $this->assertNotNull($models[0]->team_id);
    }

    /* =============================
     * DATE RANGE FILTER
     * ============================= */

    public function testDateRangeFilter()
    {
        $search = new BudgetSearch1();

        $provider = $search->search([
            'BudgetSearch1' => [
                'start_date' => '2025-01-01',
                'end_date' => '2025-01-31',
            ],
        ]);

        $models = $provider->getModels();

        $this->assertCount(1, $models);
        $this->assertEquals('monthly', $models[0]->period_type);
    }
}
