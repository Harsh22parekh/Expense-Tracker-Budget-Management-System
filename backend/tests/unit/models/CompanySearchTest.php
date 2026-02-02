<?php

namespace backend\tests\unit\models;

use backend\models\CompanySearch;
use common\fixtures\UserFixture;
use common\fixtures\CompanyFixture;

class CompanySearchTest extends \Codeception\Test\Unit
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
     * BASIC SEARCH
     * ============================= */

    public function testSearchReturnsAllCompanies()
    {
        $search = new CompanySearch();

        $provider = $search->search([]);

        $models = $provider->getModels();

        $this->assertCount(2, $models);
    }

    /* =============================
     * NAME FILTER
     * ============================= */

    public function testFilterByCompanyName()
    {
        $search = new CompanySearch();

        $provider = $search->search([
            'CompanySearch' => [
                'name' => 'Alpha',
            ],
        ]);

        $models = $provider->getModels();

        $this->assertCount(1, $models);
        $this->assertEquals('Alpha Corp', $models[0]->name);
    }

    /* =============================
     * OWNER FILTER
     * ============================= */

    public function testFilterByOwnerUsername()
    {
        $search = new CompanySearch();

        $provider = $search->search([
            'CompanySearch' => [
                'owner' => 'admin',
            ],
        ]);

        $models = $provider->getModels();

        // admin owns both companies
        $this->assertCount(2, $models);

        foreach ($models as $model) {
            $this->assertEquals(1, $model->owner_id);
        }
    }

    /* =============================
     * ADDRESS FILTER
     * ============================= */

    public function testFilterByAddress()
    {
        $search = new CompanySearch();

        $provider = $search->search([
            'CompanySearch' => [
                'address' => 'Pune',
            ],
        ]);

        $models = $provider->getModels();

        $this->assertCount(1, $models);
        $this->assertEquals('Pune', $models[0]->address);
    }

    /* =============================
     * PHONE FILTER
     * ============================= */

    public function testFilterByPhone()
    {
        $search = new CompanySearch();

        $provider = $search->search([
            'CompanySearch' => [
                'phone' => '9876',
            ],
        ]);

        $models = $provider->getModels();

        $this->assertCount(1, $models);
        $this->assertEquals('9876543210', $models[0]->phone);
    }

    /* =============================
     * GST FILTER
     * ============================= */

    public function testFilterByGst()
    {
        $search = new CompanySearch();

        $provider = $search->search([
            'CompanySearch' => [
                'gst' => '1234',
            ],
        ]);

        $models = $provider->getModels();

        $this->assertCount(1, $models);
        $this->assertStringContainsString('1234', $models[0]->gst);
    }
}
