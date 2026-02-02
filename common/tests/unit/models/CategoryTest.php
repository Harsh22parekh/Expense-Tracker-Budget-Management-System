<?php

namespace common\tests\unit\models;

use common\models\Category;
use common\models\User;
use common\fixtures\UserFixture;
use yii\db\IntegrityException;

class CategoryTest extends \Codeception\Test\Unit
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
        $model = new Category();

        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('name', $model->errors);
    }

    public function testNameMaxLength()
    {
        $model = $this->getValidCategory();
        $model->name = str_repeat('a', 101);

        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('name', $model->errors);
    }

    public function testOwnerIdMustBeInteger()
    {
        $model = $this->getValidCategory();
        $model->owner_id = 'abc';

        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('owner_id', $model->errors);
    }

    /* =============================
     * UNIQUE CONSTRAINT
     * ============================= */

    public function testDuplicateCategoryNotAllowedForSameOwner()
    {
        Category::deleteAll();

        $category1 = $this->getValidCategory();
        $this->assertTrue($category1->save());

        $category2 = $this->getValidCategory();
        $this->assertFalse($category2->save());

        $this->assertArrayHasKey('name', $category2->errors);
    }

    public function testSameCategoryAllowedForDifferentOwner()
    {
        Category::deleteAll();

        $user1 = User::find()->one();

        $user2 = new User([
            'username' => 'second_user',
            'email' => 'second@example.com',
            'password_hash' => $user1->password_hash,
            'auth_key' => 'test_key',
        ]);
        $user2->save(false);

        $category1 = new Category([
            'name' => 'Food',
            'owner_id' => $user1->id,
        ]);
        $this->assertTrue($category1->save());

        $category2 = new Category([
            'name' => 'Food',
            'owner_id' => $user2->id,
        ]);
        $this->expectException(IntegrityException::class);
        $category2->save(false);
    }


    /* =============================
     * RELATION & ACCESSORS
     * ============================= */

    public function testOwnerRelation()
    {
        $category = $this->getValidCategory();
        $category->save();

        $this->assertInstanceOf(User::class, $category->owner);
        $this->assertEquals($category->owner_id, $category->owner->id);
    }

    public function testOwnerNameAccessor()
    {
        $category = $this->getValidCategory();
        $category->save();

        $this->assertNotEmpty($category->getOwnerName());
    }

    /* =============================
     * HELPERS
     * ============================= */

    private function getValidCategory(): Category
    {
        $user = User::find()->one();
        $this->assertNotNull($user, 'User fixture not loaded');

        return new Category([
            'name' => 'Food',
            'owner_id' => $user->id,
        ]);
    }
}
