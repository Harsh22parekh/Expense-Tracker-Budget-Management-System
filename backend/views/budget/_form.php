<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use common\models\Category;
use common\models\Team;
use common\models\User;

/** @var yii\web\View $this */
/** @var common\models\Budget $model */
/** @var yii\widgets\ActiveForm $form */
?>

<?php $owner = User::findOne($model->owner_id); ?>
<div class="budget-form">

    <div class="card shadow-sm">

        <!-- HEADER -->
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="fas fa-wallet me-2"></i>
                <?= $model->isNewRecord ? 'Create Budget' : 'Update Budget' ?>
            </h5>
        </div>

        <!-- BODY -->
        <div class="card-body">

            <?php $form = ActiveForm::begin([
                'fieldConfig' => [
                    'template' => "{label}\n{input}\n{error}",
                    'errorOptions' => ['class' => 'text-danger small'],
                ],
            ]); ?>

        <div class="row">

            <!-- OWNER -->
            <div class="col-md-4 mb-3">
                <?= Html::label('Created_by', null, ['class' => 'form-label fw-semibold']) ?>
                <?= Html::textInput(
                    'owner_name',
                    $owner ? $owner->username : '',
                    [
                        'class' => 'form-control bg-light',
                        'readonly' => true,
                    ]
                ) ?>
            </div>

            <!-- CATEGORY -->
            <div class="col-md-4 mb-3">
                <?= $form->field($model, 'category_id')->dropDownList(
                    ArrayHelper::map(Category::find()->all(), 'id', 'name'),
                    [
                        'prompt' => 'Select Category',
                        'class' => 'form-select',
                    ]
                ) ?>
            </div>

            <!-- TEAM -->
            <div class="col-md-4 mb-3">
                <?= $form->field($model, 'team_id')->dropDownList(
                    ArrayHelper::map(Team::find()->all(), 'id', 'name'),
                    [
                        'prompt' => 'Select Team (optional)',
                        'class' => 'form-select',
                    ]
                ) ?>
            </div>

            <!-- OWNER ID (HIDDEN) -->
            <?= $form->field($model, 'owner_id')->hiddenInput()->label(false) ?>

            <!-- PERIOD TYPE -->
            <div class="col-md-4 mb-3">
                <?= $form->field($model, 'period_type')->dropDownList(
                    [
                        'monthly'   => 'Monthly',
                        'quarterly' => 'Quarterly',
                        'yearly'    => 'Yearly',
                    ],
                    [
                        'prompt' => 'Select Period',
                        'class' => 'form-select',
                    ]
                ) ?>
            </div>

            <!-- START DATE -->
            <div class="col-md-4 mb-3">
                <?= $form->field($model, 'start_date')->input('date', [
                    'class' => 'form-control',
                ]) ?>
            </div>

            <!-- END DATE -->
            <div class="col-md-4 mb-3">
                <?= $form->field($model, 'end_date')->input('date', [
                    'class' => 'form-control',
                ]) ?>
            </div>

            <!-- AMOUNT -->
            <div class="col-md-6 mb-3">
                <?= $form->field($model, 'amount')->textInput([
                    'class' => 'form-control',
                    'placeholder' => 'Enter budget amount'
                ]) ?>
            </div>

        </div>

        </div>

        <!-- FOOTER -->
        <div class="card-footer text-end">
            <?= Html::submitButton(
                $model->isNewRecord ? 'Create Budget' : 'Update Budget',
                ['class' => 'btn btn-success px-4']
            ) ?>
            <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-secondary ms-2']) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>
</div>
