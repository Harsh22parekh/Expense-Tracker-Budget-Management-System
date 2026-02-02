<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\Url;
use common\widgets\Alert;

/* @var $model frontend\models\ProfileForm */

$this->title = 'My Profile';
$user = Yii::$app->user->identity;

$img = ($user && $user->profile_image)
    ? '/uploads/users/' . $user->profile_image
    : '/images/default.png';
    
     /** @var \common\models\User $user */
    // print_r($user->getAvatarUrl() . '?v=' . $user->updated_at);
    // die;
?>


<div class="page-container">

    <h1 class="mb-4"><?= Html::encode($this->title) ?></h1>

    <?= Alert::widget() ?>
    <!-- FLASH MESSAGES -->
    <?php if (Yii::$app->session->hasFlash('info')): ?>
        <div class="alert alert-info"><?= Yii::$app->session->getFlash('info') ?></div>
    <?php endif; ?>

    <?php if (Yii::$app->session->hasFlash('success')): ?>
        <div class="alert alert-success"><?= Yii::$app->session->getFlash('success') ?></div>
    <?php endif; ?>

    <?php if (Yii::$app->session->hasFlash('error')): ?>
        <div class="alert alert-danger"><?= Yii::$app->session->getFlash('error') ?></div>
    <?php endif; ?>


    <div class="row">

        <!-- LEFT: PROFILE IMAGE -->
        <div class="col-lg-4">

            <div class="card shadow-sm p-4 text-center">

                <?php
                /** @var \common\models\User $user */
                ?>

            <img id="preview"
            src="<?= $user->getAvatarUrl() . '?v=' . $user->updated_at ?>"
            class="rounded-circle mb-3 d-block mx-auto"
            width="150"
            height="150"
            style="object-fit: cover; border: 3px solid #ddd;">


                <h5 class="fw-bold mb-2"><?= $user->username ?></h5>

                <?php if ($user->profile_image && !str_starts_with($user->profile_image, 'dicebear:')): ?>
                    <a href="<?= Url::to(['profile/delete-image']) ?>"
                    class="btn btn-danger btn-sm mt-2"
                    onclick="return confirm('Delete profile picture?')">
                        Delete Picture
                    </a>
                <?php endif; ?>

            </div>

        </div>

        <!-- RIGHT: PROFILE FORM -->
        <div class="col-lg-8">

            <div class="card shadow-sm p-4">

                <?php $form = ActiveForm::begin([
                    'id' => 'profile-form',
                    'options' => ['enctype' => 'multipart/form-data'],
                ]); ?>

                <?= $form->field($user, 'username')->textInput(['name' => 'User[username]']) ?>

                <?= $form->field($user, 'email')
                        ->textInput(['name' => 'User[email]']) ?>

                <label class="form-label fw-bold mt-3">Upload New Profile Image</label>

                <?= $form->field($model, 'profile_image')
                    ->fileInput(['onchange' => 'previewImage(event)'])
                    ->label(false) ?>
                    
                <div class="mt-3 d-flex gap-2">
                    <?= Html::submitButton('Save Changes', [
                        'class' => 'btn btn-primary'
                    ]) ?>

                    <?= Html::a('Cancel', ['site/index'], [
                        'class' => 'btn btn-secondary'
                    ]) ?>
                </div>

                <?php ActiveForm::end(); ?>

            </div>

        </div>

    </div>

</div>

<script>
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function(){
        document.getElementById('preview').src = reader.result;
    }
    reader.readAsDataURL(event.target.files[0]);
}
</script>
