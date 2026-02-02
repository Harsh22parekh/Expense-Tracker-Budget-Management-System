<?php
use yii\helpers\Url;
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = 'Reports';
$this->params['pageTitle'] = 'Reports';
?>

<div class="report-index">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Expense Reports</h2>
    </div>

    <!-- SUMMARY CARDS -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Current Month Total</h5>
                    <h3 class="mb-0">₹<?= number_format($totalExpenses, 2) ?></h3>
                    <small><?= date('F Y', strtotime("$year-$month-01")) ?></small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Expenses This Month</h5>
                    <h3 class="mb-0"><?= $dataProvider->query->count() ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Categories Used</h5>
                    <h3 class="mb-0"><?= count($categoryTotals) ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- ACTION BUTTONS -->
    <div class="d-flex gap-2 mb-4 flex-wrap">
        <a href="<?= Url::to(['report/generate-monthly', 'month' => $month, 'year' => $year]) ?>"
           class="btn btn-primary">
            <i class="fas fa-file-pdf"></i> Download Monthly Report
        </a>

        <a href="<?= Url::to(['report/export-csv', 'month' => $month, 'year' => $year]) ?>"
           class="btn btn-outline-success">
            <i class="fas fa-file-csv"></i> Export CSV
        </a>

        <a href="<?= Url::to(['report/summary']) ?>"
           class="btn btn-outline-primary">
            <i class="fas fa-chart-bar"></i> Detailed Reports
        </a>
    </div>

    <!-- TOP CATEGORIES -->
    <?php if (!empty($categoryTotals)): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Top Categories (This Month)</h5>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Amount</th>
                            <th>% of Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categoryTotals as $cat): ?>
                            <tr>
                                <td><?= Html::encode($cat['category_name']) ?></td>
                                <td>₹<?= number_format($cat['total_amount'], 2) ?></td>
                                <td>
                                    <?php
                                    $percent = $totalExpenses > 0
                                        ? ($cat['total_amount'] / $totalExpenses) * 100
                                        : 0;
                                    echo number_format($percent, 1) . '%';
                                    ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <!-- RECENT EXPENSES -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Recent Expenses (This Month)</h5>
        </div>
        <div class="card-body">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'layout' => "{items}\n<div class='mt-3'>{pager}</div>",

                'pager' => [
                    'class' => 'yii\bootstrap5\LinkPager',
                    'options' => ['class' => 'my-pagination'],
                    'linkContainerOptions' => ['class' => 'page-item'],
                    'linkOptions' => ['class' => 'page-link'],
                    'prevPageLabel' => '&lsaquo;',
                    'nextPageLabel' => '&rsaquo;',
                    'firstPageLabel' => false,
                    'lastPageLabel' => false,
                ],

                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],
                    [
                        'label' => 'Expense Date',
                        'value' => function ($model) {
                        return date('d M Y', strtotime($model->date));
                        }
                    ],

                    [
                        'label'=>'Team',
                        'value'=>fn($m)=> $m->team->name ?? 'Personal'
                    ],
                    
                    [
                        'attribute' => 'category.name',
                        'label' => 'Category',
                    ],
                    [
                        'attribute' => 'amount',
                        'format' => ['currency', 'INR'],
                        'contentOptions' => ['class' => 'text-end'],
                    ],
                    'description:ntext',
                    [
                        'attribute' => 'status',
                        'format' => 'raw',
                        'value' => fn($model) =>
                            $model->status === 'paid'
                                ? '<span class="badge bg-success">Paid</span>'
                                : '<span class="badge bg-warning text-dark">Unpaid</span>',
                    ],
                ],
            ]); ?>
        </div>
    </div>
</div>
