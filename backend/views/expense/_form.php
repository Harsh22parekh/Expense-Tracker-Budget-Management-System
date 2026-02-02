<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use common\models\Category;
use common\models\Team;

/** @var $model common\models\Expense */
?>

<div class="expense-form">

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <?= $model->isNewRecord ? 'Create Expense' : 'Update Expense' ?>
            </h5>
        </div>

        <div class="card-body">

            <?php $form = ActiveForm::begin([
                'options' => ['enctype' => 'multipart/form-data'],
                'fieldConfig' => [
                    'errorOptions' => ['class' => 'text-danger'],
                    'template' => "{label}\n{input}\n{error}",
                ]
            ]); ?>


            <div class="row">

                <!-- CATEGORY -->
                <div class="col-md-4 mb-3">
                    <?= $form->field($model, 'category_id')->dropDownList(
                        ArrayHelper::map(Category::find()->all(), 'id', 'name'),
                        ['prompt' => 'Select Category']
                    ) ?>
                </div>

                <!-- TEAM -->
                <div class="col-md-4 mb-3">
                    <?= $form->field($model, 'team_id')->dropDownList(
                        ArrayHelper::map(Team::find()->all(), 'id', 'name'),
                        ['prompt' => 'Personal']
                    ) ?>
                </div>

                <!-- AMOUNT -->
                <div class="col-md-4 mb-3">
                    <?= $form->field($model, 'amount')->textInput() ?>
                </div>

                <!-- DATE -->
                <div class="col-md-4 mb-3">
                    <?= $form->field($model, 'date')->input('date') ?>
                </div>

                <!-- STATUS -->
                <div class="col-md-4 mb-3">
                    <?= $form->field($model, 'status')->dropDownList([
                        'paid' => 'Paid',
                        'unpaid' => 'Unpaid',
                    ]) ?>
                </div>

                <!-- DESCRIPTION -->
                <div class="col-md-12 mb-3">
                    <?= $form->field($model, 'description')->textarea(['rows' => 3]) ?>
                </div>

                <!-- RECEIPT -->
                <div class="col-md-12 mb-3">
                    <?= $form->field($model, 'receiptFile')->fileInput([
                        'multiple' => true,
                        'accept' => 'image/*,application/pdf',
                    ])->label('Receipt (Max 5 files)') ?>
                </div>



            </div>

        </div>

        <div class="card-footer text-end">
            <?= Html::submitButton(
                $model->isNewRecord ? 'Create Expense' : 'Update Expense',
                ['class' => 'btn btn-success']
            ) ?>
            <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-secondary ms-2']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
