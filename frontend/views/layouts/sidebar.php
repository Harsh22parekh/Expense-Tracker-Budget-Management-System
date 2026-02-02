<?php
use yii\helpers\Url;
use common\models\User;

/** @var User|null $user */
$user = Yii::$app->user->identity;

/* CURRENT ROUTE */
$route = Yii::$app->controller->id . '/' . Yii::$app->controller->action->id;

/* EXPENSE ROUTES */
$expenseRoutes = [
    'expense/add',
    'expense/list',
    'expense/team-expenses',
];
$isExpenseSection = in_array($route, $expenseRoutes);

/* TEAM ROUTES */
$teamRoutes = [
    'team/index',
    'team-member/index',
    'team/my-team',
];
$isTeamSection = in_array($route, $teamRoutes);
?>


<!-- ========== DESKTOP SIDEBAR ========== -->
<div class="custom-sidebar d-none d-md-block">

    <h4>
        <i class="bi bi-coin"></i> ExpensePro
    </h4>

    <ul class="nav flex-column">

        <!-- Dashboard -->
        <li>
            <a href="<?= Url::to(['/site/index']) ?>"
               class="nav-link <?= $route === 'site/index' ? 'active' : '' ?>">
                <span><i class="bi bi-speedometer2"></i> Dashboard</span>
            </a>
        </li>

            <!-- EXPENSES  -->
        <li>
            <a class="nav-link <?= $isExpenseSection ? '' : 'collapsed' ?>"
               data-bs-toggle="collapse"
               href="#expenseMenu"
               aria-expanded="<?= $isExpenseSection ? 'true' : 'false' ?>">
                <span><i class="bi bi-wallet2"></i> Expenses</span>
                <i class="bi bi-chevron-down"></i>
            </a>

            <div class="collapse submenu ps-3 <?= $isExpenseSection ? 'show' : '' ?>" id="expenseMenu">

                <a href="<?= Url::to(['/expense/add']) ?>"
                   class="nav-link <?= $route === 'expense/add' ? 'active' : '' ?>">
                    <span><i class="bi bi-plus-circle"></i> Add Expense</span>
                </a>

                <a href="<?= Url::to(['/expense/list']) ?>"
                   class="nav-link <?= $route === 'expense/list' ? 'active' : '' ?>">
                    <span><i class="bi bi-wallet2"></i> My Expenses</span>
                </a>

                <a href="<?= Url::to(['/expense/team-expenses']) ?>"
                   class="nav-link <?= $route === 'expense/team-expenses' ? 'active' : '' ?>">
                    <span><i class="bi bi-people"></i> Team Expenses</span>
                </a>

            </div>
        </li>

      <!-- BUDGETS  -->
        <?php if ($user && (!$user->belongsToTeam() || $user->isOwner())): ?>
        <li>
            <a href="<?= Url::to(['/budget/index']) ?>"
            class="nav-link <?= $route === 'budget/index' ? 'active' : '' ?>">
                <span><i class="bi bi-piggy-bank"></i> Budgets</span>
            </a>
        </li>
        <?php endif; ?>


        <!--  ANALYTICS  -->
        <li>
            <a href="<?= Url::to(['/analytics/index']) ?>"
               class="nav-link <?= $route === 'analytics/index' ? 'active' : '' ?>">
                <span><i class="bi bi-graph-up-arrow"></i> Analytics</span>
            </a>
        </li>

        <!--  TEAM MANAGEMENT  -->
        <?php if ($user): ?>
        <li>
            <a class="nav-link <?= $isTeamSection ? '' : 'collapsed' ?>"
               data-bs-toggle="collapse"
               href="#teamMenu"
               aria-expanded="<?= $isTeamSection ? 'true' : 'false' ?>">
                <span><i class="bi bi-people-fill"></i> Team Management</span>
                <i class="bi bi-chevron-down"></i>
            </a>

            <div class="collapse submenu ps-3 <?= $isTeamSection ? 'show' : '' ?>" id="teamMenu">

                <?php if ($user->isOwner()): ?>
                    <a href="<?= Url::to(['/team/index']) ?>"
                       class="nav-link <?= $route === 'team/index' ? 'active' : '' ?>">
                        <span><i class="bi bi-diagram-3"></i> Teams</span>
                    </a>

                    <a href="<?= Url::to(['/team-member/index']) ?>"
                       class="nav-link <?= $route === 'team-member/index' ? 'active' : '' ?>">
                        <span><i class="bi bi-people"></i> Team Members</span>
                    </a>
                <?php endif; ?>

                <?php if ($user->isMember()): ?>
                    <a href="<?= Url::to(['/team/my-team']) ?>"
                       class="nav-link <?= $route === 'team/my-team' ? 'active' : '' ?>">
                        <span><i class="bi bi-people"></i> My Team</span>
                    </a>
                <?php endif; ?>

            </div>
        </li>
        <?php endif; ?>

        <!-- COMPANY -->
<?php if ($user): ?>

    <!-- OWNER: My Company -->
    <?php if ($user->isOwner()): ?>
        <li>
            <a href="<?= Url::to(['/company/index']) ?>"
               class="nav-link <?= $route === 'company/index' ? 'active' : '' ?>">
                <span><i class="bi bi-building"></i> My Company</span>
            </a>
        </li>
    <?php endif; ?>

    <!-- MEMBER: Create Company -->
    <?php if ($user->isMember() && !$user->hasCompany() && !$user->belongsToTeam()): ?>
        <li>
            <a href="<?= Url::to(['/company/create']) ?>"
               class="nav-link <?= $route === 'company/create' ? 'active' : '' ?>">
                <span><i class="bi bi-building-add"></i> Create Company</span>
            </a>
        </li>
    <?php endif; ?>

<?php endif; ?>


        <!--  REPORTS  -->
        <li>
            <a href="<?= Url::to(['/report/index']) ?>"
               class="nav-link <?= $route === 'report/index' ? 'active' : '' ?>">
                <span><i class="bi bi-file-earmark-bar-graph"></i> Reports</span>
            </a>
        </li>

    </ul>
</div>




<!-- ========== MOBILE SIDEBAR (OFFCANVAS) ========== -->
<!-- <div class="offcanvas offcanvas-start bg-dark text-white p-3 d-md-none" tabindex="-1" id="mobileSidebar">

    <h4 class="mb-4">
        <i class="bi bi-coin"></i> ExpensePro
    </h4>

    <ul class="nav flex-column">
        <li class="nav-item">
            <a href="<?= Url::to(['/site/index']) ?>" class="nav-link text-white">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= Url::to(['/expense/list']) ?>" class="nav-link text-white">
                <i class="bi bi-wallet2 me-2"></i> Expenses
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= Url::to(['/expense/add']) ?>" class="nav-link text-white">
                <i class="bi bi-plus-circle me-2"></i> Add Expense
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= Url::to(['/budget/index']) ?>" class="nav-link text-white">
                <i class="bi bi-piggy-bank me-2"></i> Budgets
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= Url::to(['/analytics/index']) ?>" class="nav-link text-white">
                <i class="bi bi-graph-up-arrow me-2"></i> Analytics
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= Url::to(['/team/index']) ?>" class="nav-link text-white">
                <i class="bi bi-diagram-3 me-2"></i> Teams
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= Url::to(['/team-member/index']) ?>" class="nav-link text-white">
                <i class="bi bi-people me-2"></i> Team Members
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= Url::to(['/company/index']) ?>" class="nav-link text-white">
                <i class="bi bi-building me-2"></i> Company
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= Url::to(['/report/index']) ?>" class="nav-link text-white">
                <i class="bi bi-file-earmark-bar-graph me-2"></i> Reports
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= Url::to(['/settings/index']) ?>" class="nav-link text-white">
                <i class="bi bi-gear me-2"></i> Settings
            </a>
        </li>
    </ul>
</div> -->
