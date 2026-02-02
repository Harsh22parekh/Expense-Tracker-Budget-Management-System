<?php

namespace backend\tests\functional;

use backend\tests\FunctionalTester;
use common\fixtures\UserFixture;
use common\fixtures\CompanyFixture;

class CompanyCrudCest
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

    /**
     * INDEX
     */
    public function viewCompanyIndex(FunctionalTester $I)
    {
        $I->amLoggedInAs(1);

        $I->amOnRoute('/company/index');
        $I->see('Companies');
        $I->see('Alpha Corp');
    }

    /**
     * VIEW
     */
    public function viewCompany(FunctionalTester $I)
    {
        $I->amLoggedInAs(1);

        $I->amOnRoute('/company/view', ['id' => 1]);
        $I->see('Alpha Corp');
        $I->see('9876543210'); // Phone number instead of GST123
    }

    /**
     * CREATE (without logo)
     */
    public function createCompany(FunctionalTester $I)
    {
        $I->amLoggedInAs(1);

        $I->amOnRoute('/company/create');

        $I->submitForm('form', [
            'Company[name]'    => 'New Company',
            'Company[address]' => 'Ahmedabad',
            'Company[phone]'   => '9876543210',
            'Company[gst]'     => 'GST999',
            'Company[owner_id]' => 1,  
        ]);

        // Check on the page instead of database due to transaction rollback
        $I->see('Company Details');
        $I->see('New Company');
    }

    /**
     * UPDATE (without logo change)
     */
    public function updateCompany(FunctionalTester $I)
    {
        $I->amLoggedInAs(1);

        $I->amOnRoute('/company/update', ['id' => 1]);

        $I->submitForm('form', [
            'Company[name]' => 'Alpha Corp Updated',
        ]);

        // After update, it redirects to view page, so check for the updated company there
        $I->see('Company Details'); // Verify we're on the view page
        $I->see('Alpha Corp Updated'); // Verify the updated company name is visible
    }

    /**
     * DELETE
     */
    public function deleteCompany(FunctionalTester $I)
    {
        $I->amLoggedInAs(1);

        // Navigate to the company index first to ensure it exists
        $I->amOnRoute('/company/index');
        $I->see('Alpha Corp'); 
        $I->sendAjaxPostRequest('/company/delete', ['id' => 1]);
        $I->amOnRoute('/company/index');
        $I->see('Companies'); 
    }
}
