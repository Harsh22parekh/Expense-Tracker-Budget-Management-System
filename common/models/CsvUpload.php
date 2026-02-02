<?php
namespace common\models;

use yii\base\Model;
use yii\web\UploadedFile;

class CsvUpload extends Model
{
    public $csvFile;
    public $savedPath;

    public function rules()
    {
        return [
            [['csvFile'], 'file', 'extensions' => 'csv',  'checkExtensionByMimeType' => false, 'skipOnEmpty' => false]
        ];
    }

    public function upload()
    {
        if ($this->validate()) {
            $path = 'uploads/csv/' . uniqid() . '.csv';

            if (!is_dir('uploads/csv')) {
                mkdir('uploads/csv', 0777, true);
            }

            $this->csvFile->saveAs($path);
            $this->savedPath = $path;
            return true;
        }
        return false;
    }
}
