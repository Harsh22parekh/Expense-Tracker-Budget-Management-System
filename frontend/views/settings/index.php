<?php

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

$this->title = "Settings";
?>

<div class="page-container">

    <h1 class="mb-4"><?= Html::encode($this->title) ?></h1>

    <?php if (Yii::$app->session->hasFlash('success')): ?>
        <div class="alert alert-success"><?= Yii::$app->session->getFlash('success') ?></div>
    <?php endif; ?>

    <div class="card shadow-sm p-4">

        <?php $form = ActiveForm::begin(); ?>

        <h4>Preferences</h4>
        <hr>

        <?= $form->field($model, 'currency')->dropDownList([
            'INR' => 'Indian Rupees (₹)',
            'USD' => 'US Dollars ($)',
            'EUR' => 'Euro (€)',
        ]) ?>

        <?= $form->field($model, 'dark_mode')->checkbox(['label' => 'Enable Dark Mode']) ?>

        <hr>

        <h4>Notifications</h4>
        <?= $form->field($model, 'email_notifications')->checkbox(['label' => 'Enable Email Notifications']) ?>

        <div class="mt-3">
            <?= Html::submitButton('Save Settings', ['class' => 'btn btn-primary']) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>

</div>
