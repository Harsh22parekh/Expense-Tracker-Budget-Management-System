<?php

namespace common\tests\unit\models;

use Yii;
use common\models\BudgetSearch;
use common\models\Budget;
use common\fixtures\UserFixture;
use common\fixtures\CategoryFixture;
use common\fixtures\BudgetFixture;
use yii\web\IdentityInterface;

class BudgetSearchTest extends \Codeception\Test\Unit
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
            'budget' => [
                'class' => BudgetFixture::class,
                'dataFile' => codecept_data_dir() . 'budget.php',
            ],
        ];
    }

    protected function _before()
    {
        parent::_before();

        // simulate logged-in user
        Yii::$app->user->login(
            \common\models\User::findOne(1)
        );
    }

    /* =============================
     * BASIC SEARCH
     * ============================= */

    public function testSearchReturnsOnlyUserBudgets()
    {
        $search = new BudgetSearch();

        $dataProvider = $search->search([]);

        $models = $dataProvider->getModels();

        $this->assertCount(2, $models);
        $this->assertEquals(1, $models[0]->owner_id);
    }

    /* =============================
     * CATEGORY NAME FILTER
     * ============================= */

    public function testFilterByCategoryName()
    {
        $search = new BudgetSearch();

        $dataProvider = $search->search([
            'BudgetSearch' => [
                'category_name' => 'Food',
            ]
        ]);

        $models = $dataProvider->getModels();

        $this->assertCount(1, $models);
        $this->assertEquals(1, $models[0]->category_id);
    }

    /* =============================
     * BUDGET TYPE FILTER
     * ============================= */

    public function testPersonalBudgetFilter()
    {
        $search = new BudgetSearch();

        $dataProvider = $search->search([
            'BudgetSearch' => [
                'budget_type' => 'personal',
            ]
        ]);

        $models = $dataProvider->getModels();

        $this->assertCount(1, $models);
        $this->assertNull($models[0]->team_id);
    }

    public function testTeamBudgetFilter()
    {
        $search = new BudgetSearch();

        $dataProvider = $search->search([
            'BudgetSearch' => [
                'budget_type' => 'team',
            ]
        ]);

        $models = $dataProvider->getModels();

        $this->assertCount(1, $models);
        $this->assertNotNull($models[0]->team_id);
    }

    /* =============================
     * DATE RANGE FILTER
     * ============================= */

    public function testDateRangeFilter()
    {
        $search = new BudgetSearch();

        $dataProvider = $search->search([
            'BudgetSearch' => [
                'start_from' => '2025-01-01',
                'end_to' => '2025-01-31',
            ]
        ]);

        $models = $dataProvider->getModels();

        $this->assertCount(1, $models);
        $this->assertEquals('monthly', $models[0]->period_type);
    }
}
