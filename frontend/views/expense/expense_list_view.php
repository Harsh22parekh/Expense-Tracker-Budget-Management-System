<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Expense $model */

$this->title = 'Expense Details';
$this->params['breadcrumbs'][] = ['label' => 'My Expenses', 'url' => ['list']];
$this->params['breadcrumbs'][] = $this->title;

\yii\web\YiiAsset::register($this);
?>

<div class="container mt-4">

    <div class="card shadow-sm border-0">

        <!-- HEADER -->
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-receipt"></i> <?= Html::encode($this->title) ?>
            </h5>

            <div class="ms-auto">
                <?= Html::a('Edit', [
                    'update',
                    'id' => $model->id,
                    'return' => Yii::$app->request->referrer
                ], [
                    'class' => 'btn btn-light btn-sm me-1'
                ]) ?>

                <?= Html::a('Delete', [
                    'delete',
                    'id' => $model->id,
                    'return' => Yii::$app->request->referrer
                ], [
                    'class' => 'btn btn-danger btn-sm',
                    'data' => [
                        'confirm' => 'Are you sure you want to delete this expense?',
                        'method' => 'post',
                    ],
                ]) ?>
            </div>
        </div>

        <!-- BODY -->
        <div class="card-body">

            <?= DetailView::widget([
                'model' => $model,
                'options' => ['class' => 'table table-bordered table-striped'],
                'template' => "
                    <tr>
                        <th style='width:220px'>{label}</th>
                        <td>{value}</td>
                    </tr>
                ",
                'attributes' => [

                    // Category
                    [
                        'label' => 'Category',
                        'value' => $model->category ? $model->category->name : '-',
                    ],

                    // Amount
                    [
                        'label' => 'Amount',
                        'value' => '₹ ' . number_format($model->amount, 2),
                    ],

                    // Date
                    [
                        'attribute' => 'date',
                        'value' => date('d-m-Y', strtotime($model->date)),
                    ],

                    // Status
                    [
                        'attribute' => 'status',
                        'format' => 'raw',
                        'value' =>
                            $model->status === 'paid'
                                ? '<span class="badge bg-success">Paid</span>'
                                : '<span class="badge bg-warning text-dark">Unpaid</span>',
                    ],

                    // Description
                    [
                        'attribute' => 'description',
                        'value' => $model->description ?: '-',
                    ],

                    // Created / Updated
                    [
                        'attribute' => 'created_at',
                        'value' => date('d-m-Y', $model->created_at),
                    ],
                    [
                        'attribute' => 'updated_at',
                        'value' => date('d-m-Y', $model->updated_at),
                    ],
                ],
            ]) ?>
<?php
$files = [];
if (!empty($model->receipt)) {
    $decoded = json_decode($model->receipt, true);
    $files = is_array($decoded) ? $decoded : [$model->receipt];
}
?>

<?php if (!empty($files)): ?>
<hr>

<h6 class="fw-semibold mb-3">
    <i class="bi bi-paperclip"></i> Receipts
</h6>

<div class="d-flex gap-2 overflow-auto receipts-row pb-2">

<?php foreach ($files as $index => $file): ?>

    <?php
        $ext = pathinfo($file, PATHINFO_EXTENSION);
        $displayName = 'Receipt_' . ($index + 1) . '.' . $ext;
    ?>

    <div class="receipt-card flex-shrink-0" style="width:240px;">
        <div class="border rounded p-1 text-center">

            <?php if (in_array(strtolower($ext), ['jpg','jpeg','png','webp'])): ?>

                <a href="/<?= $file ?>" target="_blank">
                    <img src="/<?= $file ?>"
                         class="img-fluid rounded"
                         style="max-height:100px; width:200%; object-fit:contain;">
                </a>

            <?php else: ?>

                <a href="/<?= $file ?>" target="_blank"
                   class="text-decoration-none d-block">
                    <i class="bi bi-file-earmark-pdf-fill text-danger"
                       style="font-size:34px;"></i>
                </a>

            <?php endif; ?>

            <div class="small mt-1 fw-semibold text-truncate"
                 title="<?= Html::encode($displayName) ?>">
                <?= Html::encode($displayName) ?>
            </div>

        </div>
    </div>

<?php endforeach; ?>

</div>
<?php endif; ?>



        </div>

        <!-- FOOTER -->
        <div class="card-footer bg-light text-end">
            <?= Html::a('Back', ['list'], [
                'class' => 'btn btn-primary btn-sm'
            ]) ?>
        </div>

    </div>

</div>
