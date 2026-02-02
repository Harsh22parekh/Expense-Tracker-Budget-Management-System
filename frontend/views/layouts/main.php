<?php
use frontend\assets\AppAsset;
use yii\bootstrap5\Html;

AppAsset::register($this);
?>

<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>

    <?php $this->head() ?>
</head>

<body>
<?php $this->beginBody() ?>

<div class="layout-wrapper d-flex w-100" style="height:100vh; overflow:hidden;">

    <?= $this->render('/layouts/sidebar'); ?>

    <div class="content-wrapper flex-grow-1 d-flex flex-column">

        <?= $this->render('/layouts/header'); ?>

    <div class="page-content px-4">
<?php foreach (Yii::$app->session->getAllFlashes() as $type => $message): ?>
                <div class="alert alert-<?= $type ?> alert-dismissible fade show" role="alert">
                    <?= $message ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endforeach; ?>
            <?= $content ?>
        </div>

        <?= $this->render('/layouts/footer'); ?>

    </div>

</div>


<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
