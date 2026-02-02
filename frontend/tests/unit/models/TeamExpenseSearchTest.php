<?php

namespace frontend\tests\unit\models;

use Codeception\Test\Unit;
use frontend\models\TeamExpenseSearch;
use common\models\User;
use common\fixtures\UserFixture;
use common\fixtures\ExpenseFixture;
use common\fixtures\CategoryFixture;
use Yii;

class TeamExpenseSearchTest extends Unit
{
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

    /**  Team filter: only team expenses returned */
    public function testSearchByTeamId()
    {
        $searchModel = new TeamExpenseSearch();

        $dataProvider = $searchModel->search([], [5]); // team_id = 5

        $models = $dataProvider->getModels();
        $this->assertNotEmpty($models);

        foreach ($models as $expense) {
            $this->assertEquals(5, $expense->team_id);
        }
    }

    /**  Filter by category name */
    public function testSearchByCategoryName()
    {
        $searchModel = new TeamExpenseSearch();

        $dataProvider = $searchModel->search([
            'TeamExpenseSearch' => [
                'category_name' => 'Food',
            ],
        ], [5]);

        $models = $dataProvider->getModels();
        $this->assertNotEmpty($models);

        foreach ($models as $expense) {
            // IMPORTANT: force relation (avoid column clash)
            $this->assertEquals(
                'Food',
                $expense->getCategory()->one()->name
            );
        }
    }

    /**  Filter by username */
    public function testSearchByUsername()
    {
        $searchModel = new TeamExpenseSearch();

        $dataProvider = $searchModel->search([
            'TeamExpenseSearch' => [
                'username' => 'test.test',
            ],
        ], [5]);

        foreach ($dataProvider->getModels() as $expense) {
            $this->assertEquals(
                'test.test',
                $expense->getUser()->one()->username
            );
        }
    }

    /**  Filter by user role */
    public function testSearchByRole()
    {
        $searchModel = new TeamExpenseSearch();

        $dataProvider = $searchModel->search([
            'TeamExpenseSearch' => [
                'role' => 'owner',
            ],
        ], [5]);

        foreach ($dataProvider->getModels() as $expense) {
            $this->assertEquals(
                'owner',
                $expense->getUser()->one()->role
            );
        }
    }

    /**  Invalid params should not crash */
    public function testInvalidParams()
    {
        $searchModel = new TeamExpenseSearch();

        $dataProvider = $searchModel->search([
            'TeamExpenseSearch' => [
                'date' => ['invalid'],
            ],
        ], [5]);

        $this->assertNotNull($dataProvider);
    }
}
