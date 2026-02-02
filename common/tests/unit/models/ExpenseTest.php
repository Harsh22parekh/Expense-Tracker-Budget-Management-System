<?php

namespace common\tests\unit\models;

use common\models\Expense;
use common\models\User;
use common\models\Category;
use common\fixtures\UserFixture;
use common\fixtures\CategoryFixture;
use yii\web\UploadedFile;

class ExpenseTest extends \Codeception\Test\Unit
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
        $model = new Expense();

        $this->assertFalse($model->validate());

        $this->assertArrayHasKey('user_id', $model->errors);
        $this->assertArrayHasKey('amount', $model->errors);
        $this->assertArrayHasKey('date', $model->errors);
        $this->assertArrayHasKey('status', $model->errors);
    }

    public function testAmountMustBePositive()
    {
        $model = $this->getValidExpense();
        $model->amount = 0;

        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('amount', $model->errors);
    }

    public function testInvalidStatus()
    {
        $model = $this->getValidExpense();
        $model->status = 'pending';

        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('status', $model->errors);
    }

    /* =============================
     * SCENARIO TEST
     * ============================= */

    public function testNewCategoryRequiredInWebScenario()
    {
        $model = $this->getValidExpense();
        $model->setScenario('web');
        $model->new_category = null;

        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('new_category', $model->errors);
    }

    /* =============================
     * CUSTOM FILE VALIDATORS
     * ============================= */

    public function testReceiptCountValidation()
    {
        $model = $this->getValidExpense();

        $model->receiptFile = [
            $this->fakeFile(3 * 1024 * 1024),
            $this->fakeFile(3 * 1024 * 1024),
            $this->fakeFile(3 * 1024 * 1024),
            $this->fakeFile(3 * 1024 * 1024),
            $this->fakeFile(3 * 1024 * 1024),
            $this->fakeFile(1 * 1024 * 1024), // 6th file
        ];

        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('receiptFile', $model->errors);
    }

    public function testTotalReceiptSizeValidation()
    {
        $model = $this->getValidExpense();

        $model->receiptFile = [
            $this->fakeFile(6 * 1024 * 1024),
            $this->fakeFile(5 * 1024 * 1024),
        ];

        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('receiptFile', $model->errors);
    }

    /* =============================
     * SAVE & RELATIONS
     * ============================= */

    public function testValidExpenseSave()
    {
        Expense::deleteAll();

        $model = $this->getValidExpense();
        $this->assertTrue($model->save());

        $this->assertNotNull($model->id);
    }

    public function testRelations()
    {
        Expense::deleteAll();

        $expense = $this->getValidExpense();

        // bypass validation intentionally
        $this->assertTrue($expense->save(false));

        //  reload from DB
        $expense = Expense::findOne($expense->id);

        $this->assertInstanceOf(User::class, $expense->getUser()->one());
        $this->assertInstanceOf(Category::class, $expense->getCategory()->one());
    }



    /* =============================
     * HELPERS
     * ============================= */

    private function getValidExpense(): Expense
    {
        $user = User::find()->one();
        $category = Category::find()->one();

        $this->assertNotNull($user, 'User fixture not loaded');
        $this->assertNotNull($category, 'Category fixture not loaded');

        return new Expense([
            'user_id'     => $user->id,
            'category_id' => $category->id,
            'amount'      => 500,
            'date'        => '2025-01-05',
            'status'      => 'paid',
            'description' => 'Test expense',
        ]);
    }

    private function fakeFile(int $size)
    {
        $path = codecept_output_dir() . 'dummy.pdf';

        // create dummy file if not exists
        if (!file_exists($path)) {
            file_put_contents($path, str_repeat('0', $size));
        }

        return new UploadedFile([
            'name' => 'test.pdf',
            'tempName' => $path,
            'type' => 'application/pdf',
            'size' => $size,
            'error' => UPLOAD_ERR_OK,
        ]);
    }

}
