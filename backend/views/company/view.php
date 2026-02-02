<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Company $model */

$this->title = "Company Details: " . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Companies', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>

<div class="container mt-4">

    <div class="card shadow-sm border-0">

        <!-- Header -->
       <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-building"></i> <?= Html::encode($this->title) ?>
        </h5>

        <div class="ms-auto text-end"> 
             <?= Html::a(
            '<i class="fas fa-edit"></i> Edit',
            ['update', 'id' => $model->id],
            [
                'class' => 'btn btn-warning btn-sm me-2 text-white',
                'title' => 'Edit Company'
            ]
        ) ?>  
            <?= Html::a('<i class="fas fa-trash-alt"></i> Delete', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger btn-sm',
                'data' => [
                    'confirm' => 'Are you sure you want to delete this company?',
                    'method' => 'post',
                ],
            ]) ?>
        </div>
    </div>

        <!-- Body -->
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
                    'id',
                    [
                        'label' => 'Owner',
                        'value' => $model->owner->username ?? 'N/A'
                    ],
                    'name',
                    'address:ntext',
                    'phone',
                    'gst',
                    [
                        'label' => 'Logo',
                        'format' => 'raw',
                        'value' => function ($model) {
                            if (!$model->logo) {
                                return '<span class="text-muted">No Logo</span>';
                            }

                            $frontendUrl = Yii::$app->params['frontendUrl'];

                            return Html::img(
                                $frontendUrl . '/' . $model->logo,
                                ['style' => 'height:60px; border-radius:6px; border:1px solid #ddd;']
                            );
                        }
                    ],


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

        <!-- Footer -->
        <div class="card-footer bg-light text-end">
            <?= Html::a('<i class="fas fa-arrow-left"></i> Back', ['index'], [
                'class' => 'btn btn-primary btn-sm text-white'
            ]) ?>
        </div>

    </div>

</div>
