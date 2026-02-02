<?php

namespace frontend\tests\unit\models;

use Codeception\Test\Unit;
use frontend\models\ExpenseSearch;
use common\models\User;
use common\fixtures\UserFixture;
use common\fixtures\ExpenseFixture;
use common\fixtures\CategoryFixture;
use Yii;

class ExpenseSearchTest extends Unit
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

    protected function loginAs($username)
    {
        $user = User::findOne(['username' => $username]);
        Yii::$app->user->setIdentity($user);
    }

    /** OWNER → only personal expenses */
    public function testOwnerSeesOnlyPersonalExpenses()
    {
        $this->loginAs('test.test'); // role = owner

        $searchModel = new ExpenseSearch();
        $dataProvider = $searchModel->search([]);

        foreach ($dataProvider->getModels() as $expense) {
            $this->assertNull($expense->team_id);
            $this->assertEquals(Yii::$app->user->id, $expense->user_id);
        }
    }

    /** Search by category name */
    public function testSearchByCategoryName()
    {
        $this->loginAs('test.test');

        $searchModel = new ExpenseSearch();
        $dataProvider = $searchModel->search([
            'ExpenseSearch' => [
                'category_name' => 'Food',
            ],
        ]);

        $models = $dataProvider->getModels();
        $this->assertNotEmpty($models);

        foreach ($models as $expense) {
            $this->assertStringContainsString(
                'Food',
               $expense->getCategory()->one()->name
            );
        }
    }

    /** Search by status */
    public function testSearchByStatus()
    {
        $this->loginAs('test.test');

        $searchModel = new ExpenseSearch();
        $dataProvider = $searchModel->search([
            'ExpenseSearch' => [
                'status' => 'paid',
            ],
        ]);

        foreach ($dataProvider->getModels() as $expense) {
            $this->assertEquals('paid', $expense->status);
        }
    }

    /** Invalid params should not crash */
    public function testInvalidParams()
    {
        $this->loginAs('test.test');

        $searchModel = new ExpenseSearch();
        $dataProvider = $searchModel->search([
            'ExpenseSearch' => [
                'amount' => 'invalid',
            ],
        ]);

        $this->assertNotNull($dataProvider);
    }
}
