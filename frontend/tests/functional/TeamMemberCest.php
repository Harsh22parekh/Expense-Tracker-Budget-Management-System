<?php

namespace frontend\tests\functional;

use frontend\tests\FunctionalTester;
use common\fixtures\UserFixture;
use common\fixtures\TeamFixture;
use common\fixtures\TeamMemberFixture;

class TeamMemberCest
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

    /**  Owner can view team members index */
    public function ownerCanViewIndex(FunctionalTester $I)
    {
        $this->loginAsOwner($I);
        $I->amOnPage('/team-member/index');
        $I->see('Team Members');
    }

    /**  Member cannot access team members index */
    public function memberCannotViewIndex(FunctionalTester $I)
    {
        $this->loginAsMember($I);
        $I->amOnPage('/team-member/index');
        $I->seeResponseCodeIs(403);
    }

    /**  Owner can create team member */
    public function ownerCannotCreateDuplicateTeamMember(FunctionalTester $I)
    {
        $this->loginAsOwner($I);
        $I->amOnPage('/team-member/create');

        $I->submitForm('form', [
            'TeamMember[user_id]' => 21, // already member
            'TeamMember[team_id]' => 1,
            'TeamMember[role]'    => 'member',
        ]);

        $I->see('Member already exists in this team');
    }

    /**  Member cannot create team member */
    public function memberCannotCreateTeamMember(FunctionalTester $I)
    {
        $this->loginAsMember($I);
        $I->amOnPage('/team-member/create');
        $I->seeResponseCodeIs(403);
    }

    /**  Owner can update team member */
    public function ownerCanUpdateTeamMember(FunctionalTester $I)
    {
        $this->loginAsOwner($I);
        $I->amOnPage('/team-member/update?id=1');

        $I->submitForm('form', [
            'TeamMember[role]' => 'admin',
        ]);

        $I->see('Member updated successfully!');
    }

    /**  Owner can delete team member */
    public function ownerCanDeleteTeamMember(FunctionalTester $I)
    {
        $this->loginAsOwner($I);

        $I->amOnPage('/team-member/index');
        $I->see('team.member');

        $I->sendAjaxPostRequest('/team-member/delete?id=1');

        $I->amOnPage('/team-member/index');
         $I->dontSee('team.member');
    }
}
