<?php

namespace frontend\tests\functional;

use frontend\tests\FunctionalTester;
use common\fixtures\UserFixture;
use common\fixtures\TeamFixture;
use common\fixtures\TeamMemberFixture;

class TeamCest
{
    public function _fixtures()
    {
        return [
            'user' => [
                'class' => UserFixture::class,
                'dataFile' => codecept_data_dir() . 'user.php',
            ],
            'team' => [
                'class' => TeamFixture::class,
                'dataFile' => codecept_data_dir() . 'team.php',
            ],
            'teamMember' => [
                'class' => TeamMemberFixture::class,
                'dataFile' => codecept_data_dir() . 'team_member.php',
            ],
        ];
    }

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

    /**  Owner can see team index */
    public function ownerCanViewIndex(FunctionalTester $I)
    {
        $this->loginAsOwner($I);
        $I->amOnPage('/team/index');
        $I->see('Teams');
    }

    /**  Member cannot access team index */
    public function memberCannotViewIndex(FunctionalTester $I)
    {
        $this->loginAsMember($I);
        $I->amOnPage('/team/index');
        $I->seeResponseCodeIs(403);
    }

    /**  Owner can view own team */
    public function ownerCanViewTeam(FunctionalTester $I)
    {
        $this->loginAsOwner($I);
        $I->amOnPage('/team/view?id=1');
        $I->see('My Team');
    }

    /**  Owner cannot view others team */
    public function ownerCannotViewOthersTeam(FunctionalTester $I)
    {
        $this->loginAsOwner($I);
        $I->amOnPage('/team/view?id=2');
        $I->seeResponseCodeIs(403);
    }

    /**  Owner can create team */
    public function ownerCanCreateTeam(FunctionalTester $I)
    {
        $this->loginAsOwner($I);
        $I->amOnPage('/team/create');

        $I->submitForm('form', [
            'Team[name]' => 'New Test Team',
            'Team[description]' => 'Created from test',
        ]);

        $I->see('Team created successfully!');
        $I->seeInCurrentUrl('/team/index');
    }

    /**  Owner can update team */
    public function ownerCanUpdateTeam(FunctionalTester $I)
    {
        $this->loginAsOwner($I);
        $I->amOnPage('/team/update?id=1');

        $I->submitForm('form', [
            'Team[name]' => 'Updated Team Name',
        ]);

        $I->see('Team updated successfully!');
        $I->seeInCurrentUrl('/team/view?id=1');
    }

    /**  Member cannot create team */
    public function memberCannotCreateTeam(FunctionalTester $I)
    {
        $this->loginAsMember($I);
        $I->amOnPage('/team/create');
        $I->seeResponseCodeIs(403);
    }

    /** Member can view my-team */
    public function memberCanViewMyTeam(FunctionalTester $I)
    {
        $this->loginAsMember($I);
        $I->amOnPage('/team/my-team');
        $I->see('My Team');
    }

    /** Owner cannot view my-team */
    public function ownerCannotViewMyTeam(FunctionalTester $I)
    {
        $this->loginAsOwner($I);
        $I->amOnPage('/team/my-team');
        $I->seeResponseCodeIs(403);
    }

    /** Owner can delete team */
    public function ownerCanDeleteTeam(FunctionalTester $I)
{
    $this->loginAsOwner($I);
    $I->sendAjaxPostRequest('/team/delete?id=1');
    $I->amOnPage('/team/index');
    $I->see('No results found.');
}

}
