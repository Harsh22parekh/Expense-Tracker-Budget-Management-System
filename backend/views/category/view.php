<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Category $model */

$this->title = 'Category Details';
$this->params['breadcrumbs'][] = ['label' => 'Categories', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

\yii\web\YiiAsset::register($this);
?>

<div class="container-fluid mt-3">

    <div class="card shadow-sm border-0">

        <!-- HEADER -->
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-folder"></i> <?= Html::encode($this->title) ?>
            </h5>

            <div class="ms-auto">
                <span class="badge bg-info"><?= Html::encode($model->name) ?></span>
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

                    /* ID */
                    [
                        'label' => 'Category ID',
                        'value' => $model->id,
                    ],

                    /* OWNER */
                    [
                        'label' => 'Owner',
                        'value' => $model->owner->username ?? '-',
                    ],

                    /* NAME */
                    [
                        'label' => 'Category Name',
                        'value' => $model->name,
                    ],

                    /* CREATED AT */
                    [
                        'label' => 'Created At',
                        'value' => $model->created_at && is_numeric($model->created_at) && $model->created_at > 0
                            ? date('d-m-Y', (int)$model->created_at)
                            : '-',
                    ],

                    /* UPDATED AT */
                    [
                        'label' => 'Last Updated',
                        'value' => $model->updated_at && is_numeric($model->updated_at) && $model->updated_at > 0
                            ? date('d-m-Y', (int)$model->updated_at)
                            : '-',
                    ],
                ],
            ]) ?>

        </div>

        <!-- FOOTER -->
         <div class="card-footer bg-light text-end">
            <?= Html::a('<i class="fas fa-edit"></i> Edit', ['update', 'id' => $model->id], [
                'class' => 'btn btn-warning btn-sm text-white me-2'
            ]) ?>
            <?= Html::a('<i class="fas fa-trash"></i> Delete', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger btn-sm me-2',
                'data' => [
                    'confirm' => 'Are you sure you want to delete this category?',
                    'method' => 'post',
                ],
            ]) ?>
            <?= Html::a('<i class="fas fa-arrow-left"></i> Back', ['index'], [
                'class' => 'btn btn-primary btn-sm text-white'
            ]) ?>
        </div>

    </div>

</div>
