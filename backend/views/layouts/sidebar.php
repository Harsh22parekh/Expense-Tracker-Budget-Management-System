<?php
use yii\helpers\Url;
use yii\helpers\Html;

$user = Yii::$app->user->identity;

/* CURRENT ROUTE */
$route = Yii::$app->controller->id . '/' . Yii::$app->controller->action->id;

/* USERS DROPDOWN */
$userRoutes = [
    'user/index',
    'user/create',
];
$isUserDropdown = in_array($route, $userRoutes);

/* TEAM DROPDOWN */
$teamRoutes = [
    'team/index',
    'team-member/index',
];
$isTeamDropdown = in_array($route, $teamRoutes);
?>
<aside class="admin-sidebar">

    <!-- BRAND -->
    <div class="brand-section">
        <span class="brand-title">ExpensePro</span>
    </div>

    <!-- SEARCH BAR -->
   <div class="sidebar-search">
    <input type="text" id="sidebarSearch" placeholder="Search..." class="search-input">
    <i class="fa fa-search search-icon"></i>
</div>


    <!-- MENU -->
    <nav class="menu">

        <!-- DASHBOARD -->
        <a href="<?= Url::to(['/site/index']) ?>"
           class="menu-item <?= $route === 'site/index' ? 'active' : '' ?>">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>

        <!-- USERS DROPDOWN -->
        <div class="menu-dropdown <?= $isUserDropdown ? 'open' : '' ?>">

            <div class="menu-item dropdown-toggle <?= $isUserDropdown ? 'active' : '' ?>">
                <i class="nav-icon fas fa-users"></i>
                <span>Users</span>
                <i class="right fas fa-angle-right arrow"></i>
            </div>

            <div class="dropdown-content">
                <a href="<?= Url::to(['/user/index']) ?>"
                   class="<?= $route === 'user/index' ? 'active' : '' ?>">
                    All Users
                </a>

                <a href="<?= Url::to(['/user/create']) ?>"
                   class="<?= $route === 'user/create' ? 'active' : '' ?>">
                    Add New User
                </a>
            </div>
        </div>

        <!-- EXPENSES -->
        <a href="<?= Url::to(['/expense/index']) ?>"
           class="menu-item <?= $route === 'expense/index' ? 'active' : '' ?>">
            <i class="nav-icon fas fa-receipt"></i>
            <span>Expenses</span>
        </a>

        <!-- BUDGETS -->
        <a href="<?= Url::to(['/budget/index']) ?>"
           class="menu-item <?= $route === 'budget/index' ? 'active' : '' ?>">
            <i class="nav-icon fas fa-wallet"></i>
            <span>Budgets</span>
        </a>

        <!-- CATEGORIES -->
        <a href="<?= Url::to(['/category/index']) ?>"
           class="menu-item <?= $route === 'category/index' ? 'active' : '' ?>">
            <i class="nav-icon fas fa-tags"></i>
            <span>Categories</span>
        </a>

        <!-- TEAM MANAGEMENT DROPDOWN -->
        <div class="menu-dropdown <?= $isTeamDropdown ? 'open' : '' ?>">

            <div class="menu-item dropdown-toggle <?= $isTeamDropdown ? 'active' : '' ?>">
                <i class="nav-icon fas fa-users-cog"></i>
                <span>Team Management</span>
                <i class="right fas fa-angle-right arrow"></i>
            </div>

            <div class="dropdown-content">
                <a href="<?= Url::to(['/team/index']) ?>"
                   class="<?= $route === 'team/index' ? 'active' : '' ?>">
                    <i class="fas fa-users me-2"></i> Teams
                </a>

                <a href="<?= Url::to(['/team-member/index']) ?>"
                   class="<?= $route === 'team-member/index' ? 'active' : '' ?>">
                    <i class="fas fa-user-friends me-2"></i> Team Members
                </a>
            </div>
        </div>

        <!-- COMPANY -->
        <a href="<?= Url::to(['/company/index']) ?>"
           class="menu-item <?= $route === 'company/index' ? 'active' : '' ?>">
            <i class="nav-icon fas fa-building"></i>
            <span>Company</span>
        </a>

        <!-- REPORTS -->
        <a href="<?= Url::to(['/report/index']) ?>"
           class="menu-item <?= $route === 'report/index' ? 'active' : '' ?>">
            <i class="nav-icon fas fa-file-alt"></i>
            <span>Reports</span>
        </a>

    </nav>
</aside>
