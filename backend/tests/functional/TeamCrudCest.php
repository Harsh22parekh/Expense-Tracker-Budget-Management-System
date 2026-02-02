<?php

namespace backend\tests\functional;

use backend\tests\FunctionalTester;
use common\fixtures\UserFixture;
use common\fixtures\TeamFixture;

class TeamCrudCest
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
        ];
    }

    /* =============================
     * INDEX
     * ============================= */
    public function viewTeamIndex(FunctionalTester $I)
    {
        $I->amLoggedInAs(1);

        $I->amOnRoute('/team/index');
        $I->see('Teams');
        $I->see('Alpha Team'); // actual team name from test data
    }

    /* =============================
     * VIEW
     * ============================= */
    public function viewSingleTeam(FunctionalTester $I)
    {
        $I->amLoggedInAs(1);

        $I->amOnRoute('/team/view', ['id' => 1]);
        $I->see('Team');
        $I->see('Alpha Team');
    }

    /* =============================
     * CREATE
     * ============================= */
    public function createTeam(FunctionalTester $I)
    {
        $I->amLoggedInAs(1);

        $I->amOnRoute('/team/create');

        $I->submitForm('form', [
            'Team[name]'        => 'QA Team',
            'Team[description]' => 'Quality Assurance Team',
            'Team[owner_id]'    => 1,  // Add the owner_id to avoid validation error
        ]);

        // Check on the page instead of database due to transaction rollback
        $I->see('Team Details');
        $I->see('QA Team');
    }

    /* =============================
     * UPDATE
     * ============================= */
    public function updateTeam(FunctionalTester $I)
    {
        $I->amLoggedInAs(1);

        $I->amOnRoute('/team/update', ['id' => 1]);

        $I->submitForm('form', [
            'Team[name]' => 'Dev Team Updated',
        ]);

        // Check on the page instead of database due to transaction rollback
        $I->see('Team Details');
        $I->see('Dev Team Updated');
    }

    /* =============================
     * DELETE
     * ============================= */
    public function deleteTeam(FunctionalTester $I)
    {
        $I->amLoggedInAs(1);
        $I->amOnRoute('/team/index');
        $I->see('Alpha Team'); 
        $I->sendAjaxPostRequest('/team/delete', ['id' => 1]);
        $I->amOnRoute('/team/index');
        $I->see('Teams'); // Verify we're still on the index page
    }
}
