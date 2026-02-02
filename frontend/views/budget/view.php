<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\web\YiiAsset;

/** @var yii\web\View $this */
/** @var common\models\Budget $model */

$this->title = 'Budget Details';
$this->params['breadcrumbs'][] = ['label' => 'Budgets', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

YiiAsset::register($this);
?>

<div class="budget-view">

    <div class="card shadow-sm">
        <!-- CARD HEADER -->
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">
                <i class="bi bi-wallet2"></i> <?= Html::encode($this->title) ?>
            </h4>
        </div>

        <!-- CARD BODY -->
        <div class="card-body">

            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [

                    [
                        'label' => 'Budget Type',
                        'format' => 'raw',
                        'value' => function ($model) {
                            if (empty($model->team_id)) {
                                return '<span class="badge bg-secondary">Personal Budget</span>';
                            }

                            return '<span class="badge bg-info">
                                        Team Budget - ' . Html::encode($model->team->name ?? 'N/A') . '
                                    </span>';
                        },
                    ],

                    [
                        'label' => 'Category',
                        'value' => $model->category->name ?? '-',
                    ],

                    [
                        'attribute' => 'period_type',
                        'label' => 'Period Type',
                        'value' => ucfirst($model->period_type),
                    ],

                    [
                        'attribute' => 'start_date',
                        'label' => 'Start Date',
                        'value' => $model->start_date
                            ? date('d M Y', strtotime($model->start_date))
                            : '-',
                    ],

                    [
                        'attribute' => 'end_date',
                        'label' => 'End Date',
                        'value' => $model->end_date
                            ? date('d M Y', strtotime($model->end_date))
                            : '-',
                    ],

                    [
                        'attribute' => 'amount',
                        'label' => 'Budget Amount',
                        'value' => '₹ ' . number_format($model->amount),
                    ],

                    [
                        'attribute' => 'created_at',
                        'label' => 'Created On',
                        'value' => date('d M Y', $model->created_at),
                    ],

                    [
                        'attribute' => 'updated_at',
                        'label' => 'Last Updated',
                        'value' => date('d M Y', $model->updated_at),
                    ],
                ],
                'options' => ['class' => 'table table-bordered table-striped'],
            ]) ?>

        </div>

        <!-- CARD FOOTER -->
        <div class="card-footer d-flex gap-2">
            <?= Html::a(
                '<i class="bi bi-pencil-square"></i> Update',
                ['update', 'id' => $model->id],
                ['class' => 'btn btn-primary']
            ) ?>

            <?= Html::a(
                '<i class="bi bi-trash"></i> Delete',
                ['delete', 'id' => $model->id],
                [
                    'class' => 'btn btn-danger',
                    'data' => [
                        'confirm' => 'Are you sure you want to delete this budget?',
                        'method' => 'post',
                    ],
                ]
            ) ?>

            <?= Html::a(
                '<i class="bi bi-arrow-left"></i> Back to List',
                ['index'],
                ['class' => 'btn btn-secondary']
            ) ?>
        </div>

    </div>

</div>
