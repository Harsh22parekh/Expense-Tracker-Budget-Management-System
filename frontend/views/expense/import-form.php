<?php
use yii\widgets\ActiveForm;
use yii\helpers\Url;

$this->title = 'Import Expenses';
$this->params['pageTitle'] = 'Import CSV';
?>

<div class="card p-4" style="max-width: 600px; margin: 20px auto;">

    <h5 class="mb-4">Upload CSV</h5>

    <?php $form = ActiveForm::begin([
        'options' => ['enctype' => 'multipart/form-data'],
        'fieldConfig' => [
        'errorOptions' => ['class' => 'text-danger'],
        'template' => "{label}\n{input}\n{error}",
    ]
    ]); ?>

        <div class="mb-3">
            <?= $form->field($uploadModel, 'csvFile')->fileInput()->label('Choose CSV File') ?>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button class="btn btn-primary px-4">Upload & Preview</button>
            <a href="<?= Url::to(['expense/list']) ?>" class="btn btn-outline-secondary px-4">Cancel</a>
        </div>

    <?php ActiveForm::end(); ?>

</div>
