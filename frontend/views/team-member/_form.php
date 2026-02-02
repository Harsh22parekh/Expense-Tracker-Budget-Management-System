<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\TeamMember $model */
/** @var array $teamList */

?>

<div class="container mt-3">

    <div class="card shadow-sm border-0">

        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="bi bi-person-plus-fill"></i>
                <?= $model->isNewRecord ? 'Add Team Member' : 'Update Team Member' ?>
            </h5>
        </div>

        <div class="card-body">

            <?php $form = ActiveForm::begin([
                'fieldConfig' => [
                    'errorOptions' => ['class' => 'text-danger'],
                    'template' => "<label class='form-label fw-semibold'>{label}</label>\n{input}\n{error}",
                ]
            ]); ?>

            <div class="row">

                <!-- Team Selection -->
                <div class="col-md-6 mb-3">
                    <?= $form->field($model, 'team_id')
                        ->dropDownList($teamList, [
                            'prompt' => 'Select Team',
                            'class' => 'form-select'
                        ]) ?>
                </div>

                
                <!-- Email Input -->
            <div class="col-md-6 mb-3">
                <?php if ($model->isNewRecord): ?>
                    <?= $form->field($model, 'userEmail')
                        ->textInput([
                            'placeholder' => 'Registered user email',
                            'class' => 'form-control'
                        ]) ?>
                <?php else: ?>
                    <label class="form-label fw-semibold">Email</label>
                    <input type="text" class="form-control" value="<?= $model->user->email ?>" readonly>
                <?php endif; ?>
            </div>


            </div>

            <div class="d-flex justify-content-between mt-3">

                <?= Html::a('<i class="bi bi-arrow-left"></i> Back', ['index'], [
                    'class' => 'btn btn-secondary'
                ]) ?>

                <?= Html::submitButton(
                    $model->isNewRecord ? '<i class="bi bi-check-circle"></i> Add Member' : '<i class="bi bi-save"></i> Save Changes',
                    ['class' => 'btn btn-success']
                ) ?>
            </div>

            <?php ActiveForm::end(); ?>

        </div>

    </div>

</div>
