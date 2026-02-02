<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\Company $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="company-form">

    <div class="card shadow-sm">

        <!-- HEADER -->
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="fas fa-building me-2"></i>
                <?= $model->isNewRecord ? 'Create Company' : 'Update Company' ?>
            </h5>
        </div>

        <!-- BODY -->
        <div class="card-body">

            <?php $form = ActiveForm::begin([
                'options' => ['enctype' => 'multipart/form-data'],
                'fieldConfig' => [
                    'template' => "{label}\n{input}\n{error}",
                    'errorOptions' => ['class' => 'text-danger small'],
                ],
            ]); ?>

            <div class="row">

                <!-- COMPANY NAME -->
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'name')->textInput([
                        'maxlength' => true,
                        'placeholder' => 'Enter company name',
                    ]) ?>
                </div>

                <!-- PHONE -->
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'phone')->textInput([
                        'maxlength' => true,
                        'placeholder' => 'Enter phone number',
                    ]) ?>
                </div>

                <!-- ADDRESS -->
                <div class="col-md-12 mb-3">
                    <?= $form->field($model, 'address')->textarea([
                        'rows' => 3,
                        'placeholder' => 'Enter company address',
                    ]) ?>
                </div>

                <!-- GST -->
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'gst')->textInput([
                        'maxlength' => true,
                        'placeholder' => 'GST Number',
                    ]) ?>
                </div>

                <!-- LOGO -->
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'logoFile')->fileInput([
                        'class' => 'form-control',
                    ]) ?>

                    <?php if (!$model->isNewRecord && $model->logo): ?>
                        <div class="mt-2">
                            <small class="text-muted d-block mb-1">Current Logo:</small>

                            <?php $frontendUrl = Yii::$app->params['frontendUrl']; ?>

                            <?= Html::img(
                                $frontendUrl . '/' . $model->logo,
                                [
                                    'style' => 'height:60px; border-radius:6px; border:1px solid #ddd;',
                                ]
                            ) ?>
                        </div>
                    <?php endif; ?>
                </div>


            </div>

        </div>

        <!-- FOOTER -->
        <div class="card-footer text-end">
            <?= Html::submitButton(
                $model->isNewRecord ? 'Create Company' : 'Update Company',
                ['class' => 'btn btn-success px-4']
            ) ?>
            <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-secondary ms-2']) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>
</div>
