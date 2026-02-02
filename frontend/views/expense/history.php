<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = "Expense History";
$this->params['pageTitle'] = "Expense History";
?>

<!-- FILTER CARD -->
<div class="card p-3 mb-3">
    <h5>Filter Expenses</h5>

    <form method="get">
        <div class="row g-3">

            <div class="col-md-3">
            <label>Category</label>
            <input type="text"
                name="category_name"
                class="form-control"
                placeholder="Food, Travel..."
                value="<?= Html::encode(Yii::$app->request->get('category_name')) ?>">
        </div>

            <div class="col-md-2">
        <label>Type</label>
        <select name="type" class="form-control">
            <option value="">All</option>
            <option value="personal" <?= Yii::$app->request->get('type') === 'personal' ? 'selected' : '' ?>>
                Personal
            </option>
            <option value="team" <?= Yii::$app->request->get('type') === 'team' ? 'selected' : '' ?>>
                Team
            </option>
        </select>
    </div>


            <div class="col-md-2">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="">All</option>
                    <option value="paid"   <?= Yii::$app->request->get('status') === 'paid' ? 'selected' : '' ?>>Paid</option>
                    <option value="unpaid" <?= Yii::$app->request->get('status') === 'unpaid' ? 'selected' : '' ?>>Unpaid</option>
                </select>
            </div>

            <div class="col-md-2">
                <label>From Date</label>
                <input type="date" name="start" class="form-control"
                       value="<?= Html::encode(Yii::$app->request->get('start')) ?>">
            </div>

            <div class="col-md-2">
                <label>To Date</label>
                <input type="date" name="end" class="form-control"
                       value="<?= Html::encode(Yii::$app->request->get('end')) ?>">
            </div>

            <div class="col-md-1">
                <label>Min</label>
                <input type="number" name="min" class="form-control"
                       value="<?= Html::encode(Yii::$app->request->get('min')) ?>">
            </div>

            <div class="col-md-1">
                <label>Max</label>
                <input type="number" name="max" class="form-control"
                       value="<?= Html::encode(Yii::$app->request->get('max')) ?>">
            </div>

            <div class="col-md-1 d-flex align-items-end">
                <button class="btn btn-primary w-100">Filter</button>
            </div>

        </div>
    </form>
</div>

<!-- RESULTS TABLE -->
<div class="card p-3">
    <h5>Filtered Results</h5>

    <table class="table table-hover mt-2 align-middle">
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
            <?php if (!empty($expenses)): ?>
                <?php foreach ($expenses as $e): ?>
                    <tr>
                        <td><?= Html::encode($e->date) ?></td>
                        <td>
                            <?php if ($e->team_id === null): ?>
                                <span class="badge bg-primary">Personal</span>
                            <?php else: ?>
                                <span class="badge bg-success">Team</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $e->category ? $e->category->name : '-' ?></td>
                        <td>₹ <?= number_format($e->amount, 2) ?></td>
                        
                        <td><?= ucfirst(Html::encode($e->status)) ?></td>
                        <td><?= Html::encode($e->description ?: '-') ?></td>

                        <!-- RECEIPTS (Single + Multiple) -->
                        <td class="text-center align-middle" style="width:130px;">
                            <div class="d-flex justify-content-center align-items-center">
                                <?php
                                if (empty($e->receipt)) {
                                    echo '<span class="text-muted">-</span>';
                                } else {

                                    $files = json_decode($e->receipt, true);
                                    if (!is_array($files)) {
                                        $files = [$e->receipt];
                                    }

                                    $count = count($files);

                                    // SINGLE RECEIPT
                                    if ($count === 1) {
                                        echo Html::a(
                                            '<i class="bi bi-eye"></i> View',
                                            Url::to('@web/' . $files[0]),
                                            [
                                                'class'  => 'btn btn-sm btn-outline-primary px-3',
                                                'target' => '_blank'
                                            ]
                                        );
                                    }
                                    // MULTIPLE RECEIPTS
                                    else {
                                        echo Html::a(
                                            '<i class="bi bi-paperclip"></i> View (' . $count . ')',
                                            Url::to(['expense/view', 'id' => $e->id]),
                                            [
                                                'class' => 'btn btn-sm btn-outline-primary px-3',
                                                'title' => 'View all receipts'
                                            ]
                                        );
                                    }
                                }
                                ?>
                            </div>
                        </td>

                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center text-muted">
                        No expenses found.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
