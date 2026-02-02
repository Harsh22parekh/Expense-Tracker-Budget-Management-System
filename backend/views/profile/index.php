<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = "My Profile";
?>

<div class="card card-primary card-outline">
    <div class="card-body box-profile">

        <div class="text-center">
            <img class="profile-user-img img-fluid img-circle"
                 src="<?= $model->profile_image ? '/uploads/users/'.$model->profile_image : '/images/default.png' ?>"
                 alt="User profile picture"
                 style="width:120px; height:120px; object-fit:cover;">
        </div>

        <h3 class="profile-username text-center"><?= Html::encode($model->username) ?></h3>
        <p class="text-muted text-center">Admin</p>

        <?php $form = ActiveForm::begin([
            'options' => ['enctype' => 'multipart/form-data'],
            'fieldConfig' => [
                    'errorOptions' => ['class' => 'text-danger'],
                    'template' => "{label}\n{input}\n{error}",
            ]
        ]); ?>

        <?= $form->field($model, 'username')->textInput() ?>

        <?= $form->field($model, 'email')->input('email') ?>

        <?= $form->field($model, 'imageFile')->fileInput() ?>

 <div class="form-group mt-3 d-flex gap-2">

    <?= Html::submitButton('Save Changes', ['class' => 'btn btn-primary w-50']) ?>

    <a href="<?= Yii::$app->urlManager->createUrl(['site/index']) ?>" 
       class="btn btn-secondary w-50">
        Cancel
    </a>

</div>



        <?php ActiveForm::end(); ?>
    </div>
</div>

