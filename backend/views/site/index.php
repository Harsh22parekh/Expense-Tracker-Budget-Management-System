<?php
use yii\helpers\Html;
$this->title = 'Dashboard';
?>

<!-- DASHBOARD TOP CARDS -->
<div class="row">

    <!-- Total Users -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3><?= number_format($totalUsers) ?></h3>
                <p>Total Users</p>
            </div>
            <div class="icon"><i class="fa-solid fa-users"></i></div>
            <a href="<?= \yii\helpers\Url::to(['/user/index']) ?>" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Total Expenses -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>₹<?= number_format($totalExpenses) ?></h3>
                <p>Total Expenses</p>
            </div>
            <div class="icon"><i class="fa-solid fa-receipt"></i></div>
            <a href="<?= \yii\helpers\Url::to(['/expense/index']) ?>" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Monthly Expenses -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>₹<?= number_format($monthlyExpenses) ?></h3>
                <p>This Month</p>
            </div>
            <div class="icon"><i class="fa-solid fa-calendar-days"></i></div>
            <a href="<?= \yii\helpers\Url::to(['/report/index']) ?>" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Total Categories -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3><?= number_format($totalCategories) ?></h3>
                <p>Total Categories</p>
            </div>
            <div class="icon"><i class="fa-solid fa-tags"></i></div>
            <a href="<?= \yii\helpers\Url::to(['/category/index']) ?>" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

</div>

<!-- CHARTS (PIE + BAR) -->
<div class="row">

    <!-- Pie Chart -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Spending by Category</h3>
            </div>
            <div class="card-body">
                <canvas id="categoryPieChart" style="height:300px;"></canvas>
            </div>
        </div>
    </div>

    <!-- Bar Trend Chart -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Monthly Expense Trend</h3>
            </div>
            <div class="card-body">
                <canvas id="expenseBarChart" style="height:300px;"></canvas>
            </div>
        </div>
    </div>

</div>

<?php
$this->registerJs("
    window.dashboardData = {
        categoryLabels: " . json_encode(array_column($categoryData, 'category')) . ",
        categoryValues: " . json_encode(array_map(fn($r) => (float)$r['total'], $categoryData)) . ",
        monthLabels: " . json_encode($monthlyLabels) . ",
        monthValues: " . json_encode($monthlyTotals) . "
    };
", \yii\web\View::POS_HEAD);

$this->registerJsFile('@web/js/dashboard.js', [
    'depends' => [\yii\web\YiiAsset::class],
    'position' => \yii\web\View::POS_END
]);
?>

