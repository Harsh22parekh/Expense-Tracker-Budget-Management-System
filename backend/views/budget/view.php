<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Budget $model */

$this->title = 'Budget Details';
$this->params['breadcrumbs'][] = ['label' => 'All Budgets', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

\yii\web\YiiAsset::register($this);
?>

<div class="container-fluid mt-3">

    <div class="card shadow-sm border-0">

        <!-- HEADER -->
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-piggy-bank"></i> <?= Html::encode($this->title) ?>
            </h5>

                   <div class="ms-auto">
                     <?= Html::a(
            '<i class="fas fa-edit"></i> Edit',
            ['update', 'id' => $model->id],
            [
                'class' => 'btn btn-warning btn-sm me-2 text-white',
                'title' => 'Edit Budget'
            ]
        ) ?>
            <?= Html::a('<i class="fas fa-trash-alt"></i> Delete', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger btn-sm',
                'data' => [
                    'confirm' => 'Are you sure you want to delete this Budget?',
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

                    /* OWNER */
                    [
                        'label' => 'Created By',
                        'value' => $model->owner->username ?? '-',
                    ],

                    [
                        'label' => 'Budget Type',
                        'format' => 'raw',
                        'value' => $model->team_id
                            ? '<span class="badge bg-info">Team - ' . ($model->team->name ?? '-') . '</span>'
                            : '<span class="badge bg-secondary">Personal</span>',
                    ],

                    /* CATEGORY */
                    [
                        'label' => 'Category',
                        'value' => $model->category->name ?? '-',
                    ],

                    /* PERIOD */
                    [
                        'label' => 'Period',
                        'value' => ucfirst($model->period_type),
                    ],

                    /* START DATE */
                    [
                        'label' => 'Start Date',
                        'value' => $model->start_date
                            ? date('d-m-Y', strtotime($model->start_date))
                            : '-',
                    ],

                    /* END DATE */
                    [
                        'label' => 'End Date',
                        'value' => $model->end_date
                            ? date('d-m-Y', strtotime($model->end_date))
                            : '-',
                    ],

                    /* AMOUNT */
                    [
                        'label' => 'Budget Amount',
                        'value' => '₹ ' . number_format($model->amount, 2),
                    ],

                    /* CREATED */
                    [
                        'label' => 'Created At',
                        'value' => date('d-m-Y', $model->created_at),
                    ],

                    /* UPDATED */
                    [
                        'label' => 'Last Updated',
                        'value' => date('d-m-Y', $model->updated_at),
                    ],
                ],
            ]) ?>

        </div>

        <!-- FOOTER -->
         <div class="card-footer bg-light text-end">
            <?= Html::a('<i class="fas fa-arrow-left"></i> Back', ['index'], [
                'class' => 'btn btn-primary btn-sm text-white'
            ]) ?>
        </div>

    </div>

</div>
