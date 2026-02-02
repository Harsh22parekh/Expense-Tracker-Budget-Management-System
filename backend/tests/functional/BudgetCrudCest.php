<?php

namespace backend\tests\functional;

use backend\tests\FunctionalTester;
use common\fixtures\UserFixture;
use common\fixtures\CategoryFixture;
use common\fixtures\BudgetFixture;

class BudgetCest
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
            'budget' => [
                'class' => BudgetFixture::class,
                'dataFile' => codecept_data_dir() . 'budget.php',
            ],
        ];
    }

    /**
     * Login helper
     */
    protected function login(FunctionalTester $I)
    {
        $I->amOnRoute('/site/login');
        $I->fillField('LoginForm[username]', 'admin');
        $I->fillField('LoginForm[password]', 'oldpassword');
        $I->click('login-button');
        $I->see('Total Users'); 
    }

    /* =============================
     * INDEX
     * ============================= */

    public function viewBudgetIndex(FunctionalTester $I)
    {
        $this->login($I);

        $I->amOnRoute('/budget/index');
        $I->see('Budgets');
        $I->see('Food'); 
    }

    /* =============================
     * VIEW
     * ============================= */

    public function viewSingleBudget(FunctionalTester $I)
    {
        $this->login($I);

        $I->amOnRoute('/budget/view', ['id' => 1]);
        $I->see('Budget');
        $I->see('₹ 1,000.00'); // amount (formatted)
    }

    /* =============================
     * CREATE
     * ============================= */

    public function createBudget(FunctionalTester $I)
    {
        $this->login($I);

        $I->amOnRoute('/budget/create');

        $I->submitForm('form', [  
            'Budget[owner_id]'    => 1,
            'Budget[category_id]' => 2,  
            'Budget[period_type]' => 'monthly',
            'Budget[start_date]'  => '2025-02-01',  
            'Budget[end_date]'    => '2025-02-28',
            'Budget[amount]'      => 2000,
        ]);

        $I->see('Budget Details'); 
        $I->see('₹ 2,000.00'); 
    }

    /* =============================
     * UPDATE
     * ============================= */

    public function updateBudget(FunctionalTester $I)
    {
        $this->login($I);

        $I->amOnRoute('/budget/update', ['id' => 1]);

        $I->submitForm('form', [  
            'Budget[amount]' => 1500,
        ]);

        $I->see('Budget Details'); 
        $I->see('₹ 1,500.00'); 
    }

    /* =============================
     * DELETE
     * ============================= */

    public function deleteBudget(FunctionalTester $I)
    {
        $this->login($I);

        // Navigate to the budget index first to ensure it exists
        $I->amOnRoute('/budget/index');
        $I->see('All Budgets');
        $I->see('₹ 1,000.00'); 
        $I->sendAjaxPostRequest('/budget/delete', ['id' => 1]);
        $I->amOnRoute('/budget/index');

    }
}
