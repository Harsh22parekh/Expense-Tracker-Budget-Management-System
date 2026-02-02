<?php
/** @var common\models\User $user */
?>

<p>Hello <?= $user->username ?>,</p>

<p>Click below to reset your password:</p>

<p><b><?= $user->password_reset_token ?></b></p>
