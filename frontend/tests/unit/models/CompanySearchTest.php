<?php

namespace frontend\tests\unit\models;

use Codeception\Test\Unit;
use frontend\models\CompanySearch;
use common\fixtures\CompanyFixture;
use yii\data\ActiveDataProvider;

class CompanySearchTest extends Unit
{
    /**
     * Load fixtures
     */
    public function _fixtures()
    {
        return [
            'company' => [
                'class' => CompanyFixture::class,
                'dataFile' => codecept_data_dir() . 'company.php',
            ],
        ];
    }

    /** Test: search without filters */
    public function testSearchWithoutFilters()
    {
        $searchModel = new CompanySearch();

        $dataProvider = $searchModel->search([]);

        $this->assertInstanceOf(ActiveDataProvider::class, $dataProvider);
        $this->assertGreaterThan(0, $dataProvider->getTotalCount());
    }

    /** Test: search by company name */
    public function testSearchByName()
    {
        $searchModel = new CompanySearch();

        $dataProvider = $searchModel->search([
            'CompanySearch' => [
                'name' => 'Tech',
            ],
        ]);

        $models = $dataProvider->getModels();

        $this->assertNotEmpty($models);

        foreach ($models as $company) {
            $this->assertStringContainsString('Tech', $company->name);
        }
    }

    /** Test: search by owner_id */
    public function testSearchByOwnerId()
    {
        $searchModel = new CompanySearch();

        $dataProvider = $searchModel->search([
            'CompanySearch' => [
                'owner_id' => 1,
            ],
        ]);

        foreach ($dataProvider->getModels() as $company) {
            $this->assertEquals(1, $company->owner_id);
        }
    }

    /** Test: invalid parameter should not break search */
    public function testInvalidParams()
    {
        $searchModel = new CompanySearch();

        $dataProvider = $searchModel->search([
            'CompanySearch' => [
                'id' => 'invalid',
            ],
        ]);

        $this->assertInstanceOf(ActiveDataProvider::class, $dataProvider);
    }
}
