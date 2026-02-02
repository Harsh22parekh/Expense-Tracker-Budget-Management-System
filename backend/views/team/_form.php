<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use common\models\User;

/** @var yii\web\View $this */
/** @var common\models\Team $model */
/** @var yii\widgets\ActiveForm $form */

$owner = User::findOne($model->owner_id);
?>

<div class="team-form">

    <div class="card shadow-sm">

        <!-- HEADER -->
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="fas fa-users me-2"></i>
                <?= $model->isNewRecord ? 'Create Team' : 'Update Team' ?>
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

                <!-- OWNER (READ ONLY) -->
                <div class="col-md-6 mb-3">
                    <?= Html::label('Owner', null, ['class' => 'form-label']) ?>
                    <?= Html::textInput(
                        'owner_name',
                        $owner ? $owner->username : '',
                        [
                            'class' => 'form-control',
                            'readonly' => true,
                        ]
                    ) ?>
                </div>

                <!-- TEAM NAME -->
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'name')->textInput([
                        'maxlength' => true,
                        'placeholder' => 'Enter team name',
                    ]) ?>
                </div>

                <!-- DESCRIPTION -->
                <div class="col-md-12 mb-3">
                    <?= $form->field($model, 'description')->textarea([
                        'rows' => 4,
                        'placeholder' => 'Team description (optional)',
                    ]) ?>
                </div>

            </div>

            <!-- OWNER ID (HIDDEN) -->
            <?= $form->field($model, 'owner_id')->hiddenInput()->label(false) ?>

        </div>

        <!-- FOOTER -->
        <div class="card-footer text-end">
            <?= Html::submitButton(
                $model->isNewRecord ? 'Create Team' : 'Update Team',
                ['class' => 'btn btn-success px-4']
            ) ?>
            <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-secondary ms-2']) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>
</div>
