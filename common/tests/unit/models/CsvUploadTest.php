<?php

namespace common\tests\unit\models;

use common\models\CsvUpload;
use yii\web\UploadedFile;

class CsvUploadTest extends \Codeception\Test\Unit
{
    protected $tester;

    /* =============================
     * VALIDATION TESTS
     * ============================= */

    public function testCsvFileIsRequired()
    {
        $model = new CsvUpload();

        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('csvFile', $model->errors);
    }

    public function testInvalidFileExtension()
    {
        $model = new CsvUpload();
        $model->csvFile = $this->fakeFile('txt');

        $this->assertFalse($model->validate());
        $this->assertArrayHasKey('csvFile', $model->errors);
    }

    /* =============================
     * UPLOAD TEST
     * ============================= */

    public function testValidCsvUpload()
    {
        chdir(\Yii::getAlias('@common'));

        $model = new CsvUpload();
        $model->csvFile = $this->fakeFile('csv');

        $this->assertTrue($model->upload());

        // savedPath should be set
        $this->assertNotEmpty($model->savedPath);
        $this->assertStringEndsWith('.csv', $model->savedPath);
    }

    /* =============================
     * HELPERS
     * ============================= */

    private function fakeFile(string $extension): UploadedFile
    {
        $path = codecept_output_dir() . 'test.' . $extension;

        // create dummy file if not exists
        if (!file_exists($path)) {
            file_put_contents($path, "id,name\n1,Test\n");
        }

        return new UploadedFile([
            'name' => 'test.' . $extension,
            'tempName' => $path,
            'type' => 'text/csv',
            'size' => filesize($path),
            'error' => UPLOAD_ERR_OK,
        ]);
    }
}
