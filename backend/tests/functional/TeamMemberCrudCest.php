<?php

namespace backend\tests\functional;

use backend\tests\FunctionalTester;
use common\fixtures\UserFixture;
use common\fixtures\TeamFixture;
use common\fixtures\TeamMemberFixture;

class TeamMemberCrudCest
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
            'team_member' => [
                'class' => TeamMemberFixture::class,
                'dataFile' => codecept_data_dir() . 'team_member.php',
            ],
        ];
    }

    /* =============================
     * INDEX
     * ============================= */
    public function viewTeamMemberIndex(FunctionalTester $I)
    {
        $I->amLoggedInAs(1);

        $I->amOnRoute('/team-member/index');
        $I->see('Team Members');
        $I->see('member.user'); 
    }

    /* =============================
     * VIEW
     * ============================= */
    public function viewSingleTeamMember(FunctionalTester $I)
    {
        $I->amLoggedInAs(1);

        $I->amOnRoute('/team-member/view', ['id' => 1]);
        $I->see('Team Member');
        $I->see('member.user');
    }

    /* =============================
     * CREATE
     * ============================= */
    public function createTeamMember(FunctionalTester $I)
    {
        $I->amLoggedInAs(1);

        $I->amOnRoute('/team-member/create');

        $I->submitForm('form', [
            'TeamMember[team_id]' => 1,
            'TeamMember[user_id]' => 2,
            'TeamMember[role]'    => 'member',
        ]);

        $I->seeInDatabase('team_member', [
            'team_id' => 1,
            'user_id' => 2,
            'role'    => 'member',
        ]);
    }

    /* =============================
     * UPDATE
     * ============================= */
    public function updateTeamMember(FunctionalTester $I)
    {
        $I->amLoggedInAs(1);

        $I->amOnRoute('/team-member/update', ['id' => 1]);

        $I->submitForm('form', [
            'TeamMember[role]' => 'manager',
        ]);

        $I->see('Team Member Details'); 
        $I->see('manager'); // Verify the updated role is visible
    }

    /* =============================
     * DELETE
     * ============================= */
    public function deleteTeamMember(FunctionalTester $I)
    {
        $I->amLoggedInAs(1);
        $I->amOnRoute('/team-member/index');
        $I->see('member.user'); 
        $I->sendAjaxPostRequest('/team-member/delete', ['id' => 1]);
        $I->amOnRoute('/team-member/index');
        $I->see('Team Members'); 
    }
}
