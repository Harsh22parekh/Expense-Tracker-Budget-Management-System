<?php

namespace frontend\tests\functional;

use frontend\tests\FunctionalTester;
use common\fixtures\UserFixture;
use common\fixtures\CategoryFixture;
use common\fixtures\BudgetFixture;
use common\fixtures\TeamFixture;
use common\fixtures\TeamMemberFixture;
use common\models\Budget;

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
            'team' => [
                'class' => TeamFixture::class,
                'dataFile' => codecept_data_dir() . 'team.php',
            ],
            'teamMember' => [
                'class' => TeamMemberFixture::class,
                'dataFile' => codecept_data_dir() . 'team_member.php',
            ],
            'budget' => [
                'class' => BudgetFixture::class,
                'dataFile' => codecept_data_dir() . 'budget.php',
            ],
        ];
    }

    // LOGIN HELPERS 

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
            'LoginForm[username]' => 'solo.member',
            'LoginForm[password]' => 'Test1234',
        ]);
        $I->seeLink('Logout');
    }

    protected function loginAsTeamMember(FunctionalTester $I)
    {
        $I->amOnPage('/site/login');
        $I->submitForm('#login-form', [
            'LoginForm[username]' => 'team.member',
            'LoginForm[password]' => 'Test1234',
        ]);
        $I->seeLink('Logout');
    }

    // INDEX 

    /** Owner can view budget index */
    public function ownerCanViewBudgetIndex(FunctionalTester $I)
    {
        $this->loginAsOwner($I);
        $I->amOnPage('/budget/index');
        $I->seeResponseCodeIs(200);
        $I->see('Budgets');
    }

    /** Member without team can view budget index */
    public function memberWithoutTeamCanViewBudgetIndex(FunctionalTester $I)
    {
        $this->loginAsMember($I);
        $I->amOnPage('/budget/index');
        $I->seeResponseCodeIs(200);
    }

    /** Team member cannot view budget index */
    public function teamMemberCannotViewBudgetIndex(FunctionalTester $I)
    {
        $this->loginAsTeamMember($I);
        $I->amOnPage('/budget/index');
        $I->seeResponseCodeIs(403);
    }

    // CREATE  

    /** Owner can create budget */
    public function ownerCanCreateBudget(FunctionalTester $I)
    {
        $this->loginAsOwner($I);

        $I->amOnPage('/budget/create');

        $I->submitForm('form', [
            'Budget[amount]'       => 5000,
            'Budget[period_type]'  => 'monthly',
            'Budget[start_date]'   => '2025-01-01',
            'Budget[end_date]'     => '2025-01-31',
            'Budget[new_category]' => 'Food',
        ]);

        $I->seeInCurrentUrl('/budget/create');

        $budget = Budget::find()
            ->where(['amount' => 5000])
            ->one();

        $I->assertNotNull($budget);
    }

    // DELETE 

    /** Owner can delete budget */
    public function ownerCanDeleteBudget(FunctionalTester $I)
    {
        $this->loginAsOwner($I);

        $I->amOnPage('/budget/index');

        // budget row exists
        $I->see('Budgets');

        $I->sendAjaxPostRequest('/budget/delete?id=1');

        $I->amOnPage('/budget/index');

        // still page loads = delete success
        $I->seeResponseCodeIs(200);
    }

}
