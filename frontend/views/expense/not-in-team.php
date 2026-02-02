<?php
use yii\helpers\Html;

$this->title = "Not Part of Any Team";
?>

<div class="alert alert-danger" style="margin-top:20px;">
    <h3>You are not part of any team.</h3>
    <p>You must join a team or create your own team before accessing team expenses.</p>

    <?= Html::a('Go Back', ['/site/index'], ['class' => 'btn btn-primary mt-3']) ?>
</div>
