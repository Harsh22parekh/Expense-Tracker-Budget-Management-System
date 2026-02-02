<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Teams', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>

<div class="container mt-4">

    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-people-fill"></i> <?= Html::encode($this->title) ?>
            </h5>

            <div>
                <?= Html::a('<i class="bi bi-pencil-square"></i> Edit', ['update', 'id' => $model->id], [
                    'class' => 'btn btn-light btn-sm me-1'
                ]) ?>

                <?= Html::a('<i class="bi bi-trash"></i> Delete', ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-danger btn-sm',
                    'data' => [
                        'confirm' => 'Are you sure you want to delete this team?',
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
                    'name',
                    'description:ntext',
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

        <!-- Team Members Section -->
        <div class="card-body border-top">

            <h5><i class="bi bi-person-lines-fill"></i> Team Members (<?= count($model->members) ?>)</h5>

            <?php if (empty($model->members)): ?>
                <p class="text-muted">No members added yet.</p>
            <?php else: ?>

                <table class="table table-hover table-bordered mt-2">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Added On</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($model->members as $i => $member): ?>
                            <tr>
                                <td><?= $i+1 ?></td>
                                <td><?= $member->user->username ?></td>
                                <td><?= $member->user->email ?></td>
                                <td>
                                    <?php if ($member->role == 'owner'): ?>
                                        <span class="badge bg-primary">Owner</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Member</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= date('d M Y', $member->created_at) ?></td>
                                <td>
                                    <a href="<?= \yii\helpers\Url::to(['/team-member/delete', 'id' => $member->id]) ?>"
                                       class="btn btn-sm btn-danger"
                                       data-confirm="Remove this member?"
                                       data-method="post">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

            <?php endif; ?>

            <div class="text-end mt-3">
                <?= Html::a('<i class="bi bi-person-plus"></i> Add Member', ['/team-member/create'], [
                    'class' => 'btn btn-success btn-sm'
                ]) ?>
            </div>

        </div>

        <div class="card-footer bg-light text-end">
            <?= Html::a('<i class="bi bi-arrow-left"></i> Back to Teams', ['index'], [
                'class' => 'btn btn-secondary btn-sm'
            ]) ?>
        </div>
    </div>

</div>
