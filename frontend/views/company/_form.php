<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\Company $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="container mt-4">

    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="bi bi-building"></i>
                <?= $model->isNewRecord ? 'Create Company' : 'Update Company' ?>
            </h5>
        </div>

        <div class="card-body p-4">

            <?php $form = ActiveForm::begin([
                'options' => ['enctype' => 'multipart/form-data'],
                'fieldConfig' => [
                    'errorOptions' => ['class' => 'text-danger'],
                    'template' => "
                        <label class='form-label fw-semibold mb-1'>{label}</label>
                        {input}
                        <div class='mt-1'>{error}</div>
                    ",
                ]
            ]); ?>

            <div class="row">
                
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'name')->textInput([
                        'maxlength' => true,
                        'class' => 'form-control',
                        'placeholder' => 'Company name'
                    ]) ?>
                </div>

                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'phone')->textInput([
                        'maxlength' => true,
                        'class' => 'form-control',
                        'placeholder' => 'Contact number'
                    ]) ?>
                </div>

                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'gst')->textInput([
                        'maxlength' => true,
                        'class' => 'form-control',
                        'placeholder' => 'GST Number'
                    ]) ?>
                </div>

                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'logo')->fileInput([
                        'class' => 'form-control'
                    ]) ?>
                </div>

                <div class="col-md-12 mb-3">
                    <?= $form->field($model, 'address')->textarea([
                        'rows' => 4,
                        'class' => 'form-control',
                        'placeholder' => 'Company address'
                    ]) ?>
                </div>

            </div>

            <div class="d-flex justify-content-between mt-3">

                <?= Html::a('<i class="bi bi-arrow-left"></i> Back', ['index'], [
                    'class' => 'btn btn-secondary'
                ]) ?>

                <?= Html::submitButton(
                    '<i class="bi bi-check-circle"></i> Save Company',
                    ['class' => 'btn btn-success px-4']
                ) ?>

            </div>

            <?php ActiveForm::end(); ?>

        </div>
    </div>

</div>
