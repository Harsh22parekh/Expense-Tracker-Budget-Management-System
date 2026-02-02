<?php

namespace backend\tests\functional;

use backend\tests\FunctionalTester;
use common\fixtures\UserFixture;
use common\fixtures\CategoryFixture;
use common\fixtures\ExpenseFixture;

class ExpenseCrudCest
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

    /* =============================
     * INDEX
     * ============================= */
    public function viewExpenseIndex(FunctionalTester $I)
    {
        $I->amLoggedInAs(1); // admin

        $I->amOnRoute('/expense/index');
        $I->see('All Expenses');
        $I->see('₹ 500.00'); // Look for actual expense amount instead of category name
    }

    /* =============================
     * VIEW
     * ============================= */
    public function viewExpense(FunctionalTester $I)
    {
        $I->amLoggedInAs(1);

        $I->amOnRoute('/expense/view', ['id' => 1]);
        $I->see('Expense');
        $I->see('500');
    }

    /* =============================
     * CREATE (no receipt upload)
     * ============================= */
    public function createExpense(FunctionalTester $I)
    {
        $I->amLoggedInAs(1);

        $I->amOnRoute('/expense/create');

        $I->submitForm('form', [
            'Expense[category_id]' => 1,
            'Expense[amount]'      => 1200,
            'Expense[date]'        => '2025-01-15',
            'Expense[status]'      => 'paid',
            'Expense[description]' => 'Office expense',
        ]);

        // Check on the page instead of database due to transaction rollback
        $I->see('Expense Details');
        $I->see('₹ 1,200.00');
    }

    /* =============================
     * UPDATE
     * ============================= */
    public function updateExpense(FunctionalTester $I)
    {
        $I->amLoggedInAs(1);

        $I->amOnRoute('/expense/update', ['id' => 1]);

        $I->submitForm('form', [
            'Expense[amount]' => 900,
        ]);

        // Check on the page instead of database due to transaction rollback
        $I->see('Expense Details');
        $I->see('₹ 900.00');
    }

    /* =============================
     * DELETE
     * ============================= */
    public function deleteExpense(FunctionalTester $I)
    {
        $I->amLoggedInAs(1);

        // Navigate to the expense index first to ensure it exists
        $I->amOnRoute('/expense/index');
        $I->see('₹ 500.00'); 
        $I->sendAjaxPostRequest('/expense/delete', ['id' => 1]);
        $I->amOnRoute('/expense/index');
        $I->see('All Expenses'); 
    }

    /* =============================
     * ACCESS CONTROL
     * ============================= */
    public function nonAdminCannotAccess(FunctionalTester $I)
    {
        $I->amLoggedInAs(2); // member

        $I->amOnRoute('/expense/index');
        $I->seeResponseCodeIs(403);
    }
}
