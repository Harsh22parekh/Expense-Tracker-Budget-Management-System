<?php 
use yii\helpers\Url; 
use yii\helpers\Html;
?>
<?php $this->params['pageTitle'] = "Dashboard"; ?>

<?php if ($budgetAlert): ?>
    <div class="alert alert-<?= $budgetAlertType ?> alert-dismissible fade show mb-3" role="alert">
        <strong><?= $budgetAlert ?></strong>
        (<?= number_format($percentageUsed, 1) ?>%)

        <!-- CLOSE BUTTON -->
        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Close">
        </button>
    </div>
<?php endif; ?>



<?php if ($isOwner): ?>
<form method="get" class="mb-3">
    <div class="d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Dashboard</h5>

        <select name="scope"
                class="form-select w-auto"
                onchange="this.form.submit()">

            <option value="personal" <?= $scope === 'personal' ? 'selected' : '' ?>>
                My Personal Expenses
            </option>

            <option value="team_all" <?= $scope === 'team_all' ? 'selected' : '' ?>>
                Team Expenses (All)
            </option>

            <?php foreach ($teams as $team): ?>
                <option value="team_<?= $team->id ?>"
                    <?= $scope === "team_{$team->id}" ? 'selected' : '' ?>>
                    Team: <?= $team->name ?>
                </option>
            <?php endforeach; ?>

        </select>
    </div>
</form>
<?php else: ?>
  <form method="get" class="mb-3">
    <select name="scope" class="form-select w-auto" onchange="this.form.submit()">
        <option value="personal" <?= $scope === 'personal' ? 'selected' : '' ?>>
            My Expenses
        </option>
        <option value="team_all" <?= $scope === 'team_all' ? 'selected' : '' ?>>
            Team Expenses
        </option>
    </select>
</form>
<?php endif; ?>

<div class="row">

    <div class="col-md-3">
        <div class="card shadow p-3">
            <h6>Total Expenses</h6>
            <h3 class="text-danger">₹<?= number_format($totalExpenses) ?></h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow p-3">
            <h6>This Month</h6>
            <h3 class="text-warning">₹<?= number_format($monthlyExpenses) ?></h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow p-3">
            <h6>Monthly Budget</h6>
            <h3 class="text-success">₹<?= number_format($monthlyBudget) ?></h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow p-3">
            <h6>Remaining</h6>
            <h3 class="text-primary">₹<?= number_format($remaining) ?></h3>
        </div>
    </div>

</div>

<div class="row mt-4">

    <!-- CATEGORY PIE -->
    <div class="col-md-6">
        <div class="card p-3 shadow chart-card">
            <h6>Category Breakdown</h6>
            <div class="chart-wrapper">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>

    <!-- TREND CHART -->
    <div class="col-md-6">
        <div class="card p-3 shadow chart-card">
            <h6>Monthly Trend</h6>
            <div class="chart-wrapper">
                <canvas id="trendChart"></canvas>
            </div>
        </div>
    </div>

</div>


<div class="card shadow p-3 mt-4">
    <h6 class="mb-3">Recent Expense History</h6>

    <table class="table table-hover">
        <thead>
        <tr>
            <th>Date</th>
            <th>Type</th>
            <th>Category</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Description</th>
            <th>Receipt</th>
        </tr>
        </thead>

        <tbody>
        <?php foreach ($history as $h): ?>
            <tr>
                <td><?= $h->date ?></td>
                <td>
                    <?php if ($h->team_id === null): ?>
                        <span class="badge bg-primary">Personal</span>
                    <?php else: ?>
                        <span class="badge bg-success">Team</span>
                    <?php endif; ?>
                </td>
               <td><?= $h->category ? $h->category->name : '-' ?></td>
                <td class="text-danger fw-bold">₹<?= number_format($h->amount) ?></td>
                <td><?= ucfirst($h->status) ?></td>
                <td><?= Html::encode($h->description ?: '-') ?></td>
                <td class="text-center">
                <?php
                if (empty($h->receipt)) {
                    echo '<span class="text-muted">-</span>';
                } else {

                    // JSON → array
                    $files = json_decode($h->receipt, true);
                    if (!is_array($files)) {
                        $files = [$h->receipt];
                    }

                    $count = count($files);

                    // SINGLE RECEIPT
                    if ($count === 1) {
                        echo Html::a(
                            '<i class="bi bi-eye"></i> View',
                            Url::to('@web/' . $files[0]),
                            [
                                'class'  => 'btn btn-sm btn-outline-primary',
                                'target' => '_blank'
                            ]
                        );
                    }
                    // MULTIPLE RECEIPTS
                    else {
                        echo Html::a(
                            '<i class="bi bi-paperclip"></i> View (' . $count . ')',
                            Url::to(['expense/view', 'id' => $h->id]),
                            [
                                'class' => 'btn btn-sm btn-outline-primary',
                                'title' => 'View all receipts'
                            ]
                        );
                    }
                }
                ?>
                </td>

            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <a href="<?= Url::to(['expense/history']) ?>" class="btn btn-outline-primary btn-sm">
        View Full History →
    </a>
</div>
<div id="dashboard-data"
     data-category-labels='<?= json_encode(array_column($categoryData, "category")) ?>'
     data-category-totals='<?= json_encode(array_column($categoryData, "total")) ?>'
     data-trend-labels='<?= json_encode($trendLabels) ?>'
     data-trend-values='<?= json_encode($trendValues) ?>'>
</div>

