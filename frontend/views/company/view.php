<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Company $model */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Companies', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>

<div class="container mt-4">

    <div class="card shadow-sm border-0">

        <!-- HEADER -->
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-building"></i> <?= Html::encode($this->title) ?></h5>

            <div>
                <?= Html::a('<i class="bi bi-pencil-square"></i> Edit', ['update', 'id' => $model->id], [
                    'class' => 'btn btn-light btn-sm me-1'
                ]) ?>

                <?= Html::a('<i class="bi bi-trash"></i> Delete', ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-danger btn-sm',
                    'data' => [
                        'confirm' => 'Are you sure you want to delete this company?',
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
                        <th style='width:200px'>{label}</th>
                        <td>{value}</td>
                    </tr>
                ",
                'attributes' => [
                    
                    'name',
                    'address:ntext',
                    'phone',
                    'gst',
                    [
                        'attribute' => 'logo',
                        'format' => 'raw',
                        'value' => function ($model) {
                            if (!$model->logo) {
                                return "<span class='text-muted'>No logo uploaded</span>";
                            }

                            return Html::img('/' . $model->logo, [
                                'style' => 'max-width:120px; border-radius:6px; border:1px solid #ddd;'
                            ]);
                        }
                    ],

                    [
                        'attribute' => 'created_at',
                        'value' => date('d M Y', $model->created_at),
                    ],
                    [
                        'attribute' => 'updated_at',
                        'value' => date('d M Y', $model->updated_at),
                    ],
                ],
            ]) ?>

        </div>

        <!-- FOOTER -->
        <div class="card-footer bg-light text-end">
            <?= Html::a('<i class="bi bi-arrow-left"></i> Back to Companies', ['index'], [
                'class' => 'btn btn-secondary btn-sm'
            ]) ?>
        </div>

    </div>
</div>
