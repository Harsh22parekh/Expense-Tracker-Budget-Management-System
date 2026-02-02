<?php

namespace frontend\tests\functional;

use frontend\tests\FunctionalTester;
use common\fixtures\UserFixture;
use common\fixtures\CompanyFixture;

class CompanyCest
{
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

    /** Owner can view company index */
    public function ownerCanViewIndex(FunctionalTester $I)
    {
        $this->loginAsOwner($I);
        $I->amOnPage('/company/index');
        $I->seeResponseCodeIs(200);
        $I->see('Companies');
    }

    /** Member cannot view company index */
    public function memberCannotViewIndex(FunctionalTester $I)
    {
        $this->loginAsMember($I);
        $I->amOnPage('/company/index');
        $I->seeResponseCodeIs(403);
    }

    /** Owner can view own company */
    public function ownerCanViewCompany(FunctionalTester $I)
    {
        $this->loginAsOwner($I);
        $I->amOnPage('/company/view?id=1');
        $I->seeResponseCodeIs(200);
        $I->see('My Company');
    }

    /** Logged-in member can create company */
    public function memberCanCreateCompanyAndBecomeOwner(FunctionalTester $I)
    {
        $this->loginAsMember($I);

        $I->amOnPage('/company/create');

        $I->submitForm('form', [
            'Company[name]'    => 'Test Company',
            'Company[address]' => 'Test Address',
            'Company[phone]'   => '9999999999',
            'Company[gst]'     => 'GSTTEST123',
        ]);

       $I->see('Company created successfully! You are now an Owner.');
        $I->seeInCurrentUrl('/company/view');
    }

    /** Owner can update company */
    public function ownerCanUpdateCompany(FunctionalTester $I)
    {
        $this->loginAsOwner($I);

        $I->amOnPage('/company/update?id=1');

        $I->submitForm('form', [
            'Company[name]' => 'Updated Company Name',
        ]);

        $I->seeInCurrentUrl('/company/view?id=1');
        $I->see('Updated Company Name');
    }

    /** Owner can delete company */
   public function ownerCanDeleteCompany(FunctionalTester $I)
{
    $this->loginAsOwner($I);

    $I->amOnPage('/company/index');
    $I->see('Business Corp');

    // delete Business Corp (id = 2)
    $I->sendAjaxPostRequest('/company/delete?id=2');

    $I->amOnPage('/company/index');

    $I->dontSee('Business Corp');
    $I->see('Tech Solutions'); // optional sanity check
}


    /** Member cannot update company */
    public function memberCannotUpdateCompany(FunctionalTester $I)
    {
        $this->loginAsMember($I);
        $I->amOnPage('/company/update?id=1');
        $I->seeResponseCodeIs(403);
    }

    /** Member cannot delete company */
    public function memberCannotDeleteCompany(FunctionalTester $I)
    {
        $this->loginAsMember($I);
        $I->sendAjaxPostRequest('/company/delete?id=1');
        $I->seeResponseCodeIs(403);
    }
}
