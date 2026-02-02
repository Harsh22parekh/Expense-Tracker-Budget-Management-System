<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\User $user */

$verifyLink = Yii::$app->urlManager->createAbsoluteUrl([
    'site/verify-email',
    'token' => $user->verification_token
]);
?>

<div class="verify-email">
    <p>Hello <?= Html::encode($user->username) ?>,</p>

    <p>Click the link below to verify your email address:</p>

    <p>
        <?= Html::a('Verify Your Email', $verifyLink) ?>
    </p>

    <p>If you didn't create this account, no action is needed.</p>

    <hr>

</div>
