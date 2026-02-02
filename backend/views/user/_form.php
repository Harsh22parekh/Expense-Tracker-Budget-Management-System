<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\User $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="container mt-4">

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0"><?= $model->isNewRecord ? 'Create User' : 'Update User' ?></h3>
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

                <!-- Username -->
                <div class="col-md-6">
                    <?= $form->field($model, 'username')->textInput(['maxlength' => true]) ?>
                </div>

                <!-- Email -->
                <div class="col-md-6">
                    <?= $form->field($model, 'email')->input('email') ?>
                </div>

                <!-- Role -->
                <div class="col-md-6">
                    <?= $form->field($model, 'role')->dropDownList([
                        'owner' => 'Owner',
                        'member' => 'Member',
                    ], ['prompt' => 'Select Role']) ?>
                </div>

                <!-- Status -->
                <div class="col-md-6">
                    <?= $form->field($model, 'status')->dropDownList([
                        10 => 'Active',
                        0 => 'Inactive',
                    ]) ?>
                </div>

                <!-- Password Section -->
                <div class="col-md-6 mt-3">
                    <?php if ($model->isNewRecord): ?>

                        <?= $form->field($model, 'password')->passwordInput()
                            ->label("Password (for new user)") ?>

                    <?php else: ?>

                        <label class="form-label fw-bold">Password</label><br>
                        <a href="<?= \yii\helpers\Url::to(['reset-password', 'id' => $model->id]) ?>"
                           class="btn btn-warning btn-sm">
                            Reset Password
                        </a>

                    <?php endif; ?>
                </div>

                <!-- Profile Image -->
 
            <div class="col-md-6 mt-3">
                <div style="width: 100%;">
                    <?= $form->field($model, 'imageFile')->fileInput([
                        'style' => 'padding:8px; border:1px solid #ced4da; border-radius:6px; width:100%;'
                    ])->label("Image File", ['style' => 'font-weight:600; margin-bottom:6px;']) ?>
                </div>

               <?php if (!$model->isNewRecord): ?>
    <div class="mt-2">
        <img src="<?= $model->getAvatarUrl() ?>"
             width="90"
             height="90"
             class="rounded"
             style="object-fit: cover; border: 1px solid #ddd;">
    </div>
<?php endif; ?>

            </div>


            </div>

            <div class="card-footer mt-3">
                <?= Html::submitButton(
                    $model->isNewRecord ? 'Create User' : 'Update User',
                    ['class' => 'btn btn-success']
                ) ?>
                <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-secondary ms-2']) ?>
            </div>

            <?php ActiveForm::end(); ?>

        </div>
    </div>

</div>
