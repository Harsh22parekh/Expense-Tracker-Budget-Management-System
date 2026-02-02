<?php
namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\web\UploadedFile;

class Company extends ActiveRecord
{
    public $logoFile;
    
    public static function tableName() { return '{{%company}}'; }

    public function behaviors() {
        return [ TimestampBehavior::class ];
    }

    public function rules() {
        return [
            [['name', 'address', 'phone', 'gst'],'required'],
            [['address','logo','phone','gst'],'safe'],
            [['phone'], 'match', 'pattern' => '/^[0-9]{10,15}$/', 'message' => 'Phone must be 10-15 digits.'],
            [['logo'], 'file', 
            'skipOnEmpty' => true, 
            'extensions' => ['png', 'jpg', 'jpeg'], 
            'maxSize' => 2*1024*1024, 
            'tooBig' => 'Logo must be smaller than 2MB.'
        ],
        ];
    }

    public function getOwner() {
        return $this->hasOne(User::class, ['id'=>'owner_id']);
    }

    public function getTeams() {
    return $this->hasMany(Team::class, ['company_id'=>'id']);
}

public function uploadLogo() {
    if ($this->logoFile) {
        $filename = 'company_' . time() . '.' . $this->logoFile->extension;
        $path = Yii::getAlias('@frontend/web/uploads/company/' . $filename);
        if ($this->logoFile->saveAs($path)) {
            return $filename;
        }
    }
    return false;
}

public function beforeSave($insert)
{
    if (!parent::beforeSave($insert)) {
        return false;
    }

    $this->logoFile = UploadedFile::getInstance($this, 'logo');

    if ($this->logoFile) {

        $path = Yii::getAlias('@frontend/web/uploads/company');

        if (!is_dir($path)) {
            mkdir($path, 0777, true);
        }

        $fileName = 'company_' . time() . '.' . $this->logoFile->extension;

        if ($this->logoFile->saveAs($path . '/' . $fileName)) {
            $this->logo = 'uploads/company/' . $fileName;
        }
    }

    return true;
}

}