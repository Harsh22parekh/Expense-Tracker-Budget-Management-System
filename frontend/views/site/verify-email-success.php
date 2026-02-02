<?php
/** @var $user \common\models\User */
?>

<h1>Congratulations!</h1>

<p>Your email has been confirmed!</p>

<p>Welcome, <?= htmlspecialchars($user->username) ?>!</p>
