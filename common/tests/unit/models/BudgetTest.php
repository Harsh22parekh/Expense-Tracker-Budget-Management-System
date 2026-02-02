<?php

namespace common\tests\unit\models;

use Yii;
use common\models\Budget;
use common\models\User;
use common\models\Category;
use common\models\Expense;
use common\fixtures\UserFixture;
use common\fixtures\CategoryFixture;

class BudgetTest extends \Codeception\Test\Unit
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
     * VALIDATION TESTS
     * ============================= */

    public function testRequiredFields()
    {
        $model = new Budget();

        $this->assertFalse($model->validate());

        $this->assertArrayHasKey('owner_id', $model->errors);
        $this->assertArrayHasKey('period_type', $model->errors);
        $this->assertArrayHasKey('start_date', $model->errors);
        $this->assertArrayHasKey('end_date', $model->errors);
        $this->assertArrayHasKey('amount', $model->errors);
    }

    public function testInvalidPeriodType()
    {
        $model = $this->getValidBudget();
        $model->period_type = 'weekly';

        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('period_type', $model->errors);
    }

    public function testEndDateBeforeStartDate()
    {
        $model = $this->getValidBudget();
        $model->start_date = '2025-01-10';
        $model->end_date   = '2025-01-01';

        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('end_date', $model->errors);
    }

    public function testNegativeAmount()
    {
        $model = $this->getValidBudget();
        $model->amount = -100;

        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('amount', $model->errors);
    }

    /* =============================
     * CATEGORY LOGIC
     * ============================= */

    public function testCategoryRequiredWhenNewCategoryEmpty()
    {
        $model = $this->getValidBudget();
        $model->category_id = null;
        $model->new_category = null;

        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('category_id', $model->errors);
    }

    public function testNewCategoryAllowedOnCreate()
    {
        $model = $this->getValidBudget();
        $model->category_id = null;
        $model->new_category = 'New Test Category';

        $this->assertTrue($model->validate());
    }

    /* =============================
     * UNIQUE CONSTRAINT
     * ============================= */

    public function testDuplicateBudgetNotAllowed()
    {
        Budget::deleteAll();
        
        $budget1 = $this->getValidBudget();
        $this->assertTrue($budget1->save());

        $budget2 = $this->getValidBudget();

        $this->assertFalse($budget2->save());
        $this->assertArrayHasKey('owner_id', $budget2->errors);
    }

    /* =============================
     * BUSINESS LOGIC
     * ============================= */

    public function testSpentAmountCalculation()
    {
        $budget = $this->getValidBudget();
        $budget->save();

        Expense::deleteAll();

        $expense = new Expense([
            'user_id'     => $budget->owner_id,
            'category_id' => $budget->category_id,
            'amount'      => 500,
            'date'        => $budget->start_date,
        ]);
        $expense->save(false);

        $this->assertEquals(500, $budget->getSpentAmount());
    }

    public function testUsagePercentage()
    {
        $budget = $this->getValidBudget();
        $budget->amount = 1000;
        $budget->save();

        Expense::deleteAll();

        $expense = new Expense([
            'user_id'     => $budget->owner_id,
            'category_id' => $budget->category_id,
            'amount'      => 250,
            'date'        => $budget->start_date,
        ]);

        $expense->save(false);

        $this->assertEquals(25, $budget->getUsagePercentage());
    }

    public function testVariance()
    {
        $budget = $this->getValidBudget();
        $budget->amount = 1000;
        $budget->save();

        Expense::deleteAll();

       $expense = new Expense([
            'user_id'     => $budget->owner_id,
            'category_id' => $budget->category_id,
            'amount'      => 400,
            'date'        => $budget->start_date,
        ]);

        $expense->save(false);

        $this->assertEquals(600, $budget->getVariance());
    }

    /* =============================
     * HELPERS
     * ============================= */

    private function getValidBudget(): Budget
    {
        $user = User::find()->one();
        $category = Category::find()->one();

        return new Budget([
            'owner_id'    => $user->id,
            'category_id' => $category->id,
            'period_type' => 'monthly',
            'start_date'  => '2025-01-01',
            'end_date'    => '2025-01-31',
            'amount'      => 1000,
        ]);
    }
}
