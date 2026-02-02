<?php

use yii\widgets\ActiveForm;
use yii\helpers\Html;

/** @var $model backend\models\ExpenseSearch */
?>

<div class="expense-search mb-3">

    <?php $form = ActiveForm::begin([
        'method' => 'get',
    ]); ?>

    <div class="row">

        <div class="col-md-3">
            <?= $form->field($model, 'category_id')->textInput(['placeholder' => 'Category ID']) ?>
        </div>

        <div class="col-md-3">
            <?= $form->field($model, 'status')->dropDownList([
                '' => 'All',
                'paid' => 'Paid',
                'pending' => 'Pending',
            ]) ?>
        </div>

        <div class="col-md-3 mt-4">
            <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Reset', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
        </div>

    </div>

    <?php ActiveForm::end(); ?>
</div>
