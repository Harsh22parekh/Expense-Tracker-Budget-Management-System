<?php
use yii\widgets\ActiveForm;

/** @var $this yii\web\View */
?>

<h1>Email Verification</h1>

<?php foreach (Yii::$app->session->getAllFlashes() as $type => $message): ?>
    <div class="alert alert-<?= $type ?>"><?= $message ?></div>
<?php endforeach; ?>

<p>Please check your verification message.</p>
