<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Expense $model */

$this->title = 'Team Expense Details';
$this->params['breadcrumbs'][] = ['label' => 'Team Expenses', 'url' => ['team-expenses']];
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
                <?= Html::a('Edit', ['update', 'id' => $model->id], [
                    'class' => 'btn btn-light btn-sm me-1'
                ]) ?>

                <?= Html::a('Delete', ['delete', 'id' => $model->id], [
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

                    // Team Name
                    [
                        'label' => 'Team',
                        'value' => $model->team->name ?? 'N/A',
                    ],

                    // Member Name
                    [
                        'label' => 'Member Name',
                        'value' => $model->user->username ?? 'N/A',
                    ],

                    // Email
                    [
                        'label' => 'Member Email',
                        'value' => $model->user->email ?? 'N/A',
                    ],

                    // Role
                    [
                        'label' => 'Role',
                        'value' => ucfirst($model->user->role ?? '-'),
                    ],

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

                    // Receipts (single + multiple)
                    [
                        'label' => 'Receipts',
                        'format' => 'raw',
                        'value' => function ($model) {

                            if (empty($model->receipt)) {
                                return '<span class="text-muted">—</span>';
                            }

                            $files = json_decode($model->receipt, true);
                            if (!is_array($files)) {
                                $files = [$model->receipt];
                            }

                            $html = '';
                            foreach ($files as $file) {
                                $html .= Html::a(
                                    'View Receipt',
                                    '/' . $file,
                                    [
                                        'target' => '_blank',
                                        'class' => 'btn btn-sm btn-outline-primary me-1 mb-1'
                                    ]
                                );
                            }

                            return $html;
                        },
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

        </div>

        <!-- FOOTER -->
        <div class="card-footer bg-light text-end">
            <?= Html::a('Back', ['team-expenses'], [
                'class' => 'btn btn-primary btn-sm'
            ]) ?>
        </div>

    </div>

</div>
