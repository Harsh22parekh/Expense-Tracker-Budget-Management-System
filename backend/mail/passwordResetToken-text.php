<?php
/** @var common\models\User $user */
?>

Hello <?= $user->username ?>,

Reset token: <?= $user->password_reset_token ?>
