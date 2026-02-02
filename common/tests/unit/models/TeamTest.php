<?php

namespace common\tests\unit\models;

use common\models\Team;
use common\models\User;
use common\models\Company;
use common\fixtures\UserFixture;
use common\fixtures\CompanyFixture;

class TeamTest extends \Codeception\Test\Unit
{
    protected $tester;

    public function _fixtures()
    {
        return [
            'user' => [
                'class' => UserFixture::class,
                'dataFile' => codecept_data_dir() . 'user.php',
            ],
            'company' => [
                'class' => CompanyFixture::class,
                'dataFile' => codecept_data_dir() . 'company.php',
            ],
        ];
    }

    /* =============================
     * VALIDATION TESTS
     * ============================= */

    public function testRequiredFields()
    {
        $model = new Team();

        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('name', $model->errors);
        $this->assertArrayHasKey('owner_id', $model->errors);
    }

    public function testInvalidMemberEmail()
    {
        $model = $this->getValidTeam();
        $model->member_email = 'not-an-email';

        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('member_email', $model->errors);
    }

    public function testValidTeamSave()
    {
        Team::deleteAll();

        $team = $this->getValidTeam();
        $this->assertTrue($team->save());

        $this->assertNotNull($team->id);
    }

    /* =============================
     * RELATION TESTS
     * ============================= */

    public function testOwnerRelation()
    {
        $team = $this->getValidTeam();
        $team->save(false);

        $team = Team::findOne($team->id);

        $this->assertInstanceOf(User::class, $team->getOwner()->one());
    }

    public function testCompanyRelation()
    {
        $team = $this->getValidTeam();
        $team->save(false);

        $team = Team::findOne($team->id);

        $this->assertInstanceOf(Company::class, $team->getCompany()->one());
    }

    /* =============================
     * HELPERS
     * ============================= */

    private function getValidTeam(): Team
    {
        $user = User::find()->one();
        $company = Company::find()->one();

        $this->assertNotNull($user, 'User fixture missing');
        $this->assertNotNull($company, 'Company fixture missing');

        return new Team([
            'name' => 'Development Team',
            'description' => 'Backend developers',
            'owner_id' => $user->id,
            'company_id' => $company->id,
            'memberIds' => [],
        ]);
    }
}
