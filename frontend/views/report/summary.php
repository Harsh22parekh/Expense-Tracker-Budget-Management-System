<?php
use yii\helpers\Url;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

$this->title = 'Detailed Reports';
$this->params['pageTitle'] = 'Detailed Reports';
?>

<div class="report-summary">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Detailed Expense Reports</h2>
    </div>

    <!-- FILTER FORM -->
    <div class="card mb-4">
        <div class="card-body">

            <?php $form = ActiveForm::begin([
                'method' => 'get',
                'action' => ['report/summary'],
                'options' => ['class' => 'row g-3']
            ]); ?>

            <div class="col-md-3">
                <label class="form-label">Month</label>
                <?= Html::dropDownList('month', $currentMonth, [
                    '01'=>'January','02'=>'February','03'=>'March','04'=>'April',
                    '05'=>'May','06'=>'June','07'=>'July','08'=>'August',
                    '09'=>'September','10'=>'October','11'=>'November','12'=>'December',
                ], ['class'=>'form-control']) ?>
            </div>

            <div class="col-md-3">
                <label class="form-label">Year</label>
                <?php
                $years = [];
                for ($y = date('Y') - 5; $y <= date('Y') + 1; $y++) {
                    $years[$y] = $y;
                }
                ?>
                <?= Html::dropDownList('year', $currentYear, $years, ['class'=>'form-control']) ?>
            </div>

            <div class="col-md-3">
                <label class="form-label">Category</label>
                <?= Html::dropDownList(
                    'category',
                    $selectedCategory,
                    ArrayHelper::map($categories, 'id', 'name'),
                    ['class'=>'form-control','prompt'=>'All Categories']
                ) ?>
            </div>

            <div class="col-md-3">
                <label class="form-label">Team</label>
                <?= Html::dropDownList(
                    'team_filter',
                    $selectedTeam,
                    ArrayHelper::map($teams, 'id', 'name'),
                    ['class'=>'form-control','prompt'=>'All Teams']
                ) ?>
            </div>

            <div class="col-12">
                <button class="btn btn-primary">Filter</button>
                <a href="<?= Url::to(['report/summary']) ?>" class="btn btn-secondary">Reset</a>
                <a href="<?= Url::to(['report/index']) ?>" class="btn btn-outline-dark">Back</a>
            </div>

            <?php ActiveForm::end(); ?>

        </div>
    </div>

    <!-- DOWNLOAD BUTTONS (FORM KE BAHAR) -->
    <div class="mb-4">
        <a href="<?= Url::to([
            'report/generate-monthly',
            'month' => $currentMonth,
            'year'  => $currentYear,
        ]) ?>" class="btn btn-success">
            Download PDF
        </a>

        <a href="<?= Url::to([
            'report/export-csv',
            'month' => $currentMonth,
            'year'  => $currentYear,
        ]) ?>" class="btn btn-outline-success">
            Export CSV
        </a>
    </div>

    <!-- SUMMARY CARDS -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5>Total Expenses</h5>
                    <h3>₹<?= number_format($totalExpenses,2) ?></h3>
                    <small><?= date('F Y', strtotime("$currentYear-$currentMonth-01")) ?></small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5>Total Transactions</h5>
                    <h3><?= $dataProvider->getTotalCount() ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5>Categories Used</h5>
                    <h3><?= count($categoryTotals) ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- CATEGORY BREAKDOWN -->
    <?php if ($categoryTotals): ?>
    <div class="card mb-4">
        <div class="card-header"><b>Category Breakdown</b></div>
        <div class="card-body row">

            <div class="col-md-6 table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Amount</th>
                            <th>#</th>
                            <th>%</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categoryTotals as $c): ?>
                            <tr>
                                <td><?= Html::encode($c['category_name']) ?></td>
                                <td>₹<?= number_format($c['total_amount'],2) ?></td>
                                <td><?= $c['expense_count'] ?></td>
                                <td>
                                    <?= $totalExpenses > 0
                                        ? number_format(($c['total_amount']/$totalExpenses)*100,1).'%' 
                                        : '0%' ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="col-md-6 d-flex justify-content-center">
                <div style="width:280px;height:400px;">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>

        </div>
    </div>
    <?php endif; ?>

    <!-- EXPENSE LIST -->
    <div class="card">
        <div class="card-header"><b>All Expenses</b></div>
        <div class="card-body">
            <?= GridView::widget([
                'dataProvider'=>$dataProvider,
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
                'columns'=>[
                    ['class'=>'yii\grid\SerialColumn'],
                    [
                        'label'=>'Date',
                        'value'=>fn($m)=> date('d M Y', strtotime($m->date))
                    ],
                    [
                        'label'=>'Category',
                        'value'=>fn($m)=> $m->category->name ?? '-'
                    ],
                    [
                        'label'=>'Team',
                        'value'=>fn($m)=> $m->team->name ?? 'Personal'
                    ],
                    [
                        'attribute'=>'amount',
                        'format'=>['currency','INR'],
                        'contentOptions'=>['class'=>'text-end']
                    ],
                    'description:ntext',
                    [
                        'attribute'=>'status',
                        'format'=>'raw',
                        'value'=>fn($m)=> $m->status==='paid'
                            ? '<span class="badge bg-success">Paid</span>'
                            : '<span class="badge bg-warning text-dark">Unpaid</span>'
                    ]
                ]
            ]) ?>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
<?php if ($categoryTotals): ?>
new Chart(document.getElementById('categoryChart'), {
    type: 'pie',
    data: {
        labels: <?= json_encode(array_column($categoryTotals,'category_name')) ?>,
        datasets: [{
            data: <?= json_encode(array_column($categoryTotals,'total_amount')) ?>,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: { boxWidth: 12, font: { size: 12 } }
            }
        }
    }
});
<?php endif; ?>
</script>
