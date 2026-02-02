<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use common\models\Team;
use common\models\User;

/** @var yii\web\View $this */
/** @var common\models\TeamMember $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="team-member-form">

    <div class="card shadow-sm">

        <!-- HEADER -->
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="fas fa-user-plus me-2"></i>
                <?= $model->isNewRecord ? 'Add Team Member' : 'Update Team Member' ?>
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

                <!-- TEAM -->
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'team_id')->dropDownList(
                        ArrayHelper::map(
                            Team::find()->all(),
                            'id',
                            'name'
                        ),
                        [
                            'prompt' => 'Select Team',
                            'class' => 'form-select',
                        ]
                    ) ?>
                </div>

                <!-- USER -->
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'user_id')->dropDownList(
                        ArrayHelper::map(
                            User::find()->all(),
                            'id',
                            'username'
                        ),
                        [
                            'prompt' => 'Select User',
                            'class' => 'form-select',
                        ]
                    ) ?>
                </div>

                <!-- ROLE -->
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'role')->dropDownList(
                        [
                            'member' => 'Member',
                            'owner'  => 'Owner',
                        ],
                        [
                            'prompt' => 'Select Role',
                            'class' => 'form-select',
                        ]
                    ) ?>
                </div>

            </div>

        </div>

        <!-- FOOTER -->
        <div class="card-footer text-end">
            <?= Html::submitButton(
                $model->isNewRecord ? 'Add Member' : 'Update Member',
                ['class' => 'btn btn-success px-4']
            ) ?>
            <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-secondary ms-2']) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>
</div>
