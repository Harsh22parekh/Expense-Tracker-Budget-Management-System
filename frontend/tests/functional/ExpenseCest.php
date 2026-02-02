<?php

namespace frontend\tests\functional;

use frontend\tests\FunctionalTester;
use common\fixtures\UserFixture;
use common\fixtures\ExpenseFixture;
use common\fixtures\CategoryFixture;
use common\fixtures\TeamFixture;
use common\fixtures\TeamMemberFixture;

class ExpenseCest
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
            'team' => [
                'class' => TeamFixture::class,
                'dataFile' => codecept_data_dir() . 'team.php',
            ],
            'teamMember' => [
                'class' => TeamMemberFixture::class,
                'dataFile' => codecept_data_dir() . 'team_member.php',
            ],
            'expense' => [
                'class' => ExpenseFixture::class,
                'dataFile' => codecept_data_dir() . 'expense.php',
            ],
        ];
    }

    /*  LOGIN HELPERS  */

    protected function loginAsOwner(FunctionalTester $I)
    {
        $I->amOnPage('/site/login');
        $I->submitForm('#login-form', [
            'LoginForm[username]' => 'test.test',
            'LoginForm[password]' => 'Test1234',
        ]);
        $I->seeLink('Logout');
    }

    protected function loginAsMember(FunctionalTester $I)
    {
        $I->amOnPage('/site/login');
        $I->submitForm('#login-form', [
            'LoginForm[username]' => 'resend.user',
            'LoginForm[password]' => 'Test1234',
        ]);
        $I->seeLink('Logout');
    }

    /** Owner can add personal expense */
    public function ownerCanAddPersonalExpense(FunctionalTester $I)
    {
        $this->loginAsOwner($I);

        $I->amOnPage('/expense/add');

        $I->submitForm('form', [
            'Expense[new_category]' => 'Food',
            'Expense[amount]'       => 250,
            'Expense[date]'         => '2025-01-10',
            'Expense[status]'       => 'paid',
            'Expense[expense_type]' => 'personal',
        ]);

        $I->see('Expense added successfully!');
        $I->seeInCurrentUrl('/expense/list');
    }

    /** Owner can add team expense */
    public function ownerCanAddTeamExpense(FunctionalTester $I)
    {
        $this->loginAsOwner($I);

        $I->amOnPage('/expense/add');

        $I->submitForm('form', [
            'Expense[new_category]' => 'Travel',
            'Expense[amount]'       => 500,
            'Expense[date]'         => '2025-01-11',
            'Expense[status]'       => 'paid',
            'Expense[expense_type]' => 'team',
            'Expense[team_id]'      => 1,
        ]);

        $I->see('Expense added successfully!');
        $I->seeInCurrentUrl('/expense');
    }

    /** Member can add team expense */
    public function memberCanAddTeamExpense(FunctionalTester $I)
    {
        $this->loginAsMember($I);

        $I->amOnPage('/expense/add');

        $I->submitForm('form', [
            'Expense[new_category]' => 'Stationery',
            'Expense[amount]'       => 100,
            'Expense[date]'         => '2025-01-12',
            'Expense[status]'       => 'paid',
        ]);

        $I->see('Expense added successfully!');
        $I->seeInCurrentUrl('/expense');
    }

    /** Owner can view personal expenses list */
    public function ownerCanViewExpenseList(FunctionalTester $I)
    {
        $this->loginAsOwner($I);

        $I->amOnPage('/expense/list');
        $I->see('My Expenses');
    }

    /** Owner can delete expense */
    public function ownerCanDeleteExpense(FunctionalTester $I)
    {
        $this->loginAsOwner($I);

        $I->amOnPage('/expense/list');
        $I->see('Food');

        $I->sendAjaxPostRequest('/expense/delete?id=1');

        $I->amOnPage('/expense/list');
        $I->dontSee('Food');
    }

    /** Member cannot delete others expense */
    public function memberCannotDeleteOthersExpense(FunctionalTester $I)
    {
        $this->loginAsMember($I);

        $I->sendAjaxPostRequest('/expense/delete?id=1');
        $I->amOnPage('/expense/team-expenses');
        $I->see('Expense not found.');
    }

    /** Owner can view team expenses */
    public function ownerCanViewTeamExpenses(FunctionalTester $I)
    {
        $this->loginAsOwner($I);

        $I->amOnPage('/expense/team-expenses');
        $I->see('Team Expenses');
    }

    /** Member can view team expenses */
    public function memberCanViewTeamExpenses(FunctionalTester $I)
    {
        $this->loginAsMember($I);

        $I->amOnPage('/expense/team-expenses');
        $I->see('Team Expenses');
    }
}
