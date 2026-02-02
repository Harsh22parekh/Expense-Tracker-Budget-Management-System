<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\TeamMember $model */

$this->title = "Team Member Details";
$this->params['breadcrumbs'][] = ['label' => 'Team Members', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>

<div class="container mt-4">

    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-user"></i> <?= Html::encode($this->title) ?>
            </h5>

            <div class="ms-auto">
                     <?= Html::a(
            '<i class="fas fa-edit"></i> Edit',
            ['update', 'id' => $model->id],
            [
                'class' => 'btn btn-warning btn-sm me-2 text-white',
                'title' => 'Edit Team Member'
            ]
        ) ?>
                <?= Html::a('<i class="fas fa-trash-alt"></i> Delete', ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-danger btn-sm',
                    'data' => [
                        'confirm' => 'Are you sure you want to delete this member?',
                        'method' => 'post',
                    ],
                ]) ?>
            </div>
        </div>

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

                    // Team Name instead of team_id
                    [
                        'label' => 'Team Name',
                        'value' => $model->team->name ?? 'N/A',
                    ],

                    // Member Name instead of user_id
                    [
                        'label' => 'Member Name',
                        'value' => $model->user->username ?? 'N/A',
                    ],

                    // Email
                    [
                        'label' => 'Email',
                        'value' => $model->user->email ?? 'N/A',
                    ],

                    // Role
                    [
                        'label' => 'Role',
                        'value' => ucfirst($model->role),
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

        <div class="card-footer bg-light text-end">
            <?= Html::a('<i class="fas fa-arrow-left"></i> Back', ['index'], [
                'class' => 'btn btn-primary btn-sm text-white'
            ]) ?>
        </div>
    </div>

</div>
