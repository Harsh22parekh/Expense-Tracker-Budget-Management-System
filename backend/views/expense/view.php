<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Expense $model */

$this->title = 'Expense Details';
$this->params['breadcrumbs'][] = ['label' => 'All Expenses', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

\yii\web\YiiAsset::register($this);
?>

<div class="container mt-3" style="max-width: 1100px;">

    <div class="card shadow-sm border-0">

        <!-- HEADER -->
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-receipt"></i> <?= Html::encode($this->title) ?>
            </h5>

            <div class="ms-auto">
                     <?= Html::a(
            '<i class="fas fa-edit"></i> Edit',
            ['update', 'id' => $model->id],
            [
                'class' => 'btn btn-warning btn-sm me-2 text-white',
                'title' => 'Edit Expense'
            ]
        ) ?>
            <?= Html::a('<i class="fas fa-trash-alt"></i> Delete', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger btn-sm',
                'data' => [
                    'confirm' => 'Are you sure you want to delete this Expense?',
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

                    // USER
                    [
                        'label' => 'User',
                        'value' => $model->user->username ?? 'N/A',
                    ],

                    [
                        'label' => 'User Role',
                        'value' => ucfirst($model->user->role ?? '-'),
                    ],

                    // EXPENSE TYPE
                    [
                        'label' => 'Expense Type',
                        'value' => $model->team_id ? 'Team Expense' : 'Personal Expense',
                    ],

                    // TEAM
                    [
                        'label' => 'Team',
                        'value' => $model->team->name ?? '—',
                    ],

                    // CATEGORY
                    [
                        'label' => 'Category',
                        'attribute' => 'category_name', // virtual attribute
                        'value' => function ($model) {
                            return $model->category ? $model->category->name : '-';
                        },
                        'filterInputOptions' => [
                            'class' => 'form-control',
                            'placeholder' => 'Category',
                        ],
                    ],


                    // AMOUNT
                    [
                        'label' => 'Amount',
                        'value' => '₹ ' . number_format($model->amount, 2),
                    ],

                    // DATE
                    [
                        'attribute' => 'date',
                        'value' => date('d-m-Y', strtotime($model->date)),
                    ],

                    // STATUS
                    [
                        'attribute' => 'status',
                        'format' => 'raw',
                        'value' =>
                            $model->status === 'paid'
                                ? '<span class="badge bg-success">Paid</span>'
                                : '<span class="badge bg-warning text-dark">Unpaid</span>',
                    ],

                    // DESCRIPTION
                    [
                        'attribute' => 'description',
                        'value' => $model->description ?: '-',
                    ],

                   
                    // TIMESTAMPS
                    [
                        'attribute' => 'created_at',
                        'value' => date('d-m-Y H:i', $model->created_at),
                    ],
                    [
                        'attribute' => 'updated_at',
                        'value' => date('d-m-Y H:i', $model->updated_at),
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
                    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                    $displayName = 'Receipt_' . ($index + 1) . '.' . $ext;
                ?>

                <div class="receipt-card flex-shrink-0" style="width:240px;">
                    <div class="border rounded p-2 text-center bg-white">

                        <?php if (in_array($ext, ['jpg','jpeg','png','webp'])): ?>

                            <a href="<?= Yii::$app->params['frontendUrl'] . '/' . $file ?>"
                            target="_blank">
                                <img src="<?= Yii::$app->params['frontendUrl'] . '/' . $file ?>"
                                    class="img-fluid rounded"
                                    style="max-height:110px; width:100%; object-fit:contain;">
                            </a>

                        <?php else: ?>

                            <a href="<?= Url::to(['expense/receipt', 'id' => $model->id, 'index' => $index]) ?>"
                            target="_blank"
                            class="text-decoration-none d-block">
                                <i class="fas fa-file-pdf text-danger"
                                    style="font-size:38px;"></i>

                            </a>

                        <?php endif; ?>

                        <div class="small mt-2 fw-semibold text-truncate"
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
            <?= Html::a('<i class="fas fa-arrow-left"></i> Back', ['index'], [
                'class' => 'btn btn-primary btn-sm text-white'
            ]) ?>
        </div>

    </div>

</div>
