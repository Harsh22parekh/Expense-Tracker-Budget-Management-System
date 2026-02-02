<?php

namespace common\tests\unit\models;

use common\models\Company;
use common\models\User;
use common\fixtures\UserFixture;
use yii\db\IntegrityException;

class CompanyTest extends \Codeception\Test\Unit
{
    protected $tester;

    public function _fixtures()
    {
        return [
            'user' => [
                'class' => UserFixture::class,
                'dataFile' => codecept_data_dir() . 'user.php',
            ],
        ];
    }

    /* =============================
     * VALIDATION TESTS
     * ============================= */

    public function testRequiredFields()
    {
        $model = new Company();

        $this->assertFalse($model->validate());

        $this->assertArrayHasKey('name', $model->errors);
        $this->assertArrayHasKey('address', $model->errors);
        $this->assertArrayHasKey('phone', $model->errors);
        $this->assertArrayHasKey('gst', $model->errors);
    }

    public function testPhoneValidation()
    {
        $model = $this->getValidCompany();
        $model->phone = '123abc';

        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('phone', $model->errors);
    }

    public function testValidCompanySave()
    {
        Company::deleteAll();

        $model = $this->getValidCompany();
        $this->assertTrue($model->save());

        $this->assertNotNull($model->id);
    }

    /* =============================
     * FILE RULE (NO REAL UPLOAD)
     * ============================= */

    public function testLogoOptional()
    {
        $model = $this->getValidCompany();
        $model->logo = null;

        $this->assertTrue($model->validate());
    }

    /* =============================
     * RELATIONS
     * ============================= */

    public function testOwnerRelation()
    {
        $company = $this->getValidCompany();
        $company->save();

        $this->assertInstanceOf(User::class, $company->owner);
        $this->assertEquals($company->owner_id, $company->owner->id);
    }

    /* =============================
     * HELPERS
     * ============================= */

    private function getValidCompany(): Company
    {
        $user = User::find()->one();
        $this->assertNotNull($user, 'User fixture not loaded');

        return new Company([
            'name'     => 'Test Company',
            'address'  => 'Test Address',
            'phone'    => '9876543210',
            'gst'      => '27ABCDE1234F1Z5',
            'owner_id' => $user->id,
        ]);
    }
}
