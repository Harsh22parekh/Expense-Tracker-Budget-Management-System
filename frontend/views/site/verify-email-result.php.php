<?php
use yii\helpers\Html;
$this->title = $title;
?>
<div class="site-verify-email">
    <h1><?= Html::encode($this->title) ?></h1>
    <p><?= nl2br(Html::encode($message)) ?></p>
    <p>
        <?= Html::a('Go to login', ['site/login'], ['class' => 'btn btn-primary']) ?>
    </p>
</div>