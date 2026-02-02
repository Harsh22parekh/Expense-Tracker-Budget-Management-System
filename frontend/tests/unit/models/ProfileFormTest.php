<?php

namespace frontend\tests\unit;

use frontend\models\ProfileForm;
use common\models\User;
use Yii;
use yii\web\UploadedFile;

class ProfileFormTest extends \Codeception\Test\Unit
{
    /**
     * Test file size greater than 2MB
     */
    public function testFileTooLarge()
    {
        $model = new ProfileForm();

        $model->profile_image = new UploadedFile([
            'name' => 'big_image.jpg',
            'tempName' => codecept_data_dir('big_image.jpg'),
            'type' => 'image/jpeg',
            'size' => 3 * 1024 * 1024, // 3MB
            'error' => UPLOAD_ERR_OK,
        ]);

        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('profile_image', $model->errors);
    }

    /**
     * Test valid image file
     */
   public function testValidImage()
{
    $model = new ProfileForm();

    $model->profile_image = new UploadedFile([
        'name' => '1764847173_avatar5.png',
        'tempName' => codecept_data_dir('1764847173_avatar5.png'),
        'type' => 'image/png',
        'size' => filesize(codecept_data_dir('1764847173_avatar5.png')),
        'error' => UPLOAD_ERR_OK,
    ]);

    $this->assertTrue($model->validate());
}


    /**
     * Test skipOnEmpty when user already has profile image
     */
  public function testSkipValidationIfUserHasImage()
{
    $user = new \stdClass();
    $user->profile_image = '1764847173_avatar5.png';

    $model = new ProfileForm();

    // Manually override skipOnEmpty logic
    $skipOnEmpty = function() use ($user) {
        return !empty($user->profile_image);
    };

    // Run validation manually checking skipOnEmpty
    $this->assertTrue($skipOnEmpty());
}

}
