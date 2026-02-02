<?php

namespace backend\tests\unit\models;

use backend\models\UserSearch;
use common\fixtures\UserFixture;

class UserSearchTest extends \Codeception\Test\Unit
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
     * BASIC SEARCH
     * ============================= */

    public function testSearchReturnsAllUsers()
    {
        $search = new UserSearch();

        $provider = $search->search([]);

        $models = $provider->getModels();

        // admin + member
        $this->assertCount(2, $models);
    }

    /* =============================
     * USERNAME FILTER
     * ============================= */

    public function testFilterByUsername()
    {
        $search = new UserSearch();

        $provider = $search->search([
            'UserSearch' => [
                'username' => 'admin',
            ],
        ]);

        $models = $provider->getModels();

        $this->assertCount(1, $models);
        $this->assertEquals('admin', $models[0]->username);
    }

    /* =============================
     * EMAIL FILTER
     * ============================= */

    public function testFilterByEmail()
    {
        $search = new UserSearch();

        $provider = $search->search([
            'UserSearch' => [
                'email' => 'member@test.com',
            ],
        ]);

        $models = $provider->getModels();

        $this->assertCount(1, $models);
        $this->assertEquals('member@test.com', $models[0]->email);
    }

    /* =============================
     * ROLE FILTER
     * ============================= */

    public function testFilterByRole()
    {
        $search = new UserSearch();

        $provider = $search->search([
            'UserSearch' => [
                'role' => 'member',
            ],
        ]);

        $models = $provider->getModels();

        $this->assertCount(1, $models);
        $this->assertEquals('member', $models[0]->role);
    }

    /* =============================
     * STATUS FILTER
     * ============================= */

    public function testFilterByStatus()
    {
        $search = new UserSearch();

        $provider = $search->search([
            'UserSearch' => [
                'status' => 10,
            ],
        ]);

        $models = $provider->getModels();

        // both users are active
        $this->assertCount(2, $models);
    }

    /* =============================
     * CREATED DATE FILTER
     * ============================= */

    public function testFilterByCreatedDate()
    {
        $today = date('Y-m-d');

        $search = new UserSearch();

        $provider = $search->search([
            'UserSearch' => [
                'created_at' => $today,
            ],
        ]);

        $models = $provider->getModels();

        // both users created today in fixture
        $this->assertCount(2, $models);
    }

    /* =============================
     * PAGINATION (per-page)
     * ============================= */

    public function testPaginationPerPage()
    {
        $search = new UserSearch();

        $provider = $search->search([
            'per-page' => 1,
        ]);

        $pagination = $provider->getPagination();

        $this->assertEquals(1, $pagination->pageSize);
    }
}
