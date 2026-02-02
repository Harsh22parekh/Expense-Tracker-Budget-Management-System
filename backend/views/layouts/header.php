<?php
use yii\helpers\Url;
use yii\helpers\Html;

$user = Yii::$app->user->identity ?? null;
$defaultImage = Url::to('@web/adminlte/dist/img/user2-160x160.jpg');
$profileImage = $defaultImage;

if ($user && !empty($user->profile_image)) {

    $filePath = Yii::getAlias('@webroot/uploads/users/' . $user->profile_image);
    $urlPath  = Url::to('@web/uploads/users/' . $user->profile_image);

    if (file_exists($filePath)) {
        $profileImage = $urlPath;
    }
}
?>

<nav class="main-header navbar navbar-expand navbar-white navbar-light">

    <!-- LEFT -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>

        <li class="nav-item d-none d-sm-inline-block">
            <a href="<?= Url::to(['/site/index']) ?>" class="nav-link">Home</a>
        </li>
    </ul>

    <!-- RIGHT -->
    <ul class="navbar-nav ml-auto">

        <!-- Notifications -->
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
                <i class="far fa-bell"></i>
                <span class="badge badge-warning navbar-badge">15</span>
            </a>

            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <span class="dropdown-item dropdown-header">15 Notifications</span>

                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item">
                    <i class="fas fa-envelope mr-2"></i> 4 new messages
                    <span class="float-right text-muted text-sm">3 mins</span>
                </a>

                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item">
                    <i class="fas fa-users mr-2"></i> 8 friend requests
                    <span class="float-right text-muted text-sm">12 hours</span>
                </a>

                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item dropdown-footer">
                    See All Notifications
                </a>
            </div>
        </li>

        <!-- Fullscreen -->
        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>

        <!-- USER DROPDOWN -->
        <li class="nav-item dropdown">
            <a class="nav-link d-flex align-items-center" data-toggle="dropdown" href="#">
                <img src="<?= $profileImage ?>"
                     class="img-circle elevation-2"
                     alt="User Image"
                     width="32" height="32"
                     style="object-fit: cover;">

                <span class="ml-2">
                    <?= Html::encode($user->username ?? 'Guest') ?>
                </span>
            </a>

            <div class="dropdown-menu dropdown-menu-right shadow border-0">

                <a href="<?= Url::to(['/profile/index']) ?>" class="dropdown-item">
                    <i class="fas fa-user mr-2"></i> My Profile
                </a>

                <a href="<?= Url::to(['/site/settings']) ?>" class="dropdown-item">
                    <i class="fas fa-cog mr-2"></i> Settings
                </a>

                <div class="dropdown-divider"></div>

                <?= Html::beginForm(['/site/logout'], 'post') ?>
                    <button class="dropdown-item text-danger" style="border:none; background:none;">
                        <i class="fas fa-power-off mr-2"></i> Logout
                    </button>
                <?= Html::endForm(); ?>

            </div>
        </li>

    </ul>
</nav>
