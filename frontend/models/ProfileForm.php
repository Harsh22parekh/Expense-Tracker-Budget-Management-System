<?php

namespace frontend\models;

use yii\base\Model;
use yii\web\UploadedFile;
use Yii;

class ProfileForm extends Model
{
    public $profile_image;

    public function rules()
{
    return [
        [
            ['profile_image'],
            'file',
            'extensions' => ['png', 'jpg', 'jpeg'],
            'maxSize' => 2 * 1024 * 1024,
            'tooBig' => 'File must be smaller than 2MB.',
            'skipOnEmpty' => true,
        ],
    ];
}

}
