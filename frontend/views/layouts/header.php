<?php use yii\helpers\Url; ?>

<div class="dashboard-header d-flex justify-content-between align-items-center mb-4 px-3 py-2 bg-white shadow-sm">

    <!-- Left: Page Title -->
    <div class="d-flex align-items-center gap-4">
        <h4 class="fw-bold mb-0">
            <?= $this->params['pageTitle'] ?? "Dashboard"; ?>
        </h4>

        <!-- Search Bar -->
        <!-- <div class="header-search">
            <div class="input-group">
                <span class="input-group-text bg-white">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" class="form-control" placeholder="Search...">
            </div>
        </div> -->
    </div>

    <!-- Right: Icons & Profile -->
    <div class="d-flex align-items-center gap-3">

        <!-- Notification Icon -->
        <div class="position-relative">
            <i class="bi bi-bell fs-4"></i>
            <span class="badge bg-danger position-absolute top-0 start-100 translate-middle p-1 rounded-circle"></span>
        </div>

        <!-- Profile Dropdown -->
        <?php if (Yii::$app->user->isGuest): ?>

    <!-- User NOT Logged In → Show Login -->
    <a href="<?= Url::to(['/site/login']) ?>" class="btn btn-primary">
        Login
    </a>

<?php else: ?>

    
    <?php 
        /** @var \common\models\User $u */
        $u = Yii::$app->user->identity; ?>

    <!-- User Logged In → Show Profile Dropdown -->
    <div class="dropdown">
        <a class="d-flex align-items-center text-decoration-none dropdown-toggle"
           href="#"
           id="dropdownUser"
           data-bs-toggle="dropdown"
           aria-expanded="false">

            <img src="<?= $u->getAvatarUrl() . '?v=' . $u->updated_at ?>"
            class="rounded-circle me-2"
            width="35"
            height="35"
            style="object-fit: cover;">


            <span class="fw-semibold">
                <?= Yii::$app->user->identity->username ?>
            </span>
        </a>

        <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="dropdownUser">
            <li><a class="dropdown-item" href="<?= Url::to(['/settings/index']) ?>">Settings</a></li>
            <li><a class="dropdown-item" href="<?= Url::to(['/profile/index']) ?>">My Profile</a></li>
            <li><hr class="dropdown-divider"></li>

            <li>
                <a class="dropdown-item text-danger"
                   href="<?= Url::to(['/site/logout']) ?>"
                   data-method="post">
                   Logout
                </a>
            </li>
        </ul>
    </div>

<?php endif; ?>


    </div>
</div>
