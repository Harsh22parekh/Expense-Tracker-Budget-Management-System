<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\User $model */

$this->title = "User Details";
$this->params['breadcrumbs'][] = ['label' => 'Users', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

\yii\web\YiiAsset::register($this);
?>

<section class="content">
    <div class="container-fluid">

        <div class="row justify-content-center">
            <div class="col-md-9">

                <div class="card shadow-sm border-0">

                    <!-- HEADER -->
                    <div class="card-header bg-primary text-white d-flex align-items-center">
                    <h5 class="mb-0 d-flex align-items-center">
                        <i class="fas fa-user me-2"></i>
                        <?= Html::encode($this->title) ?>
                    </h5>

                    <!-- RIGHT SIDE BUTTONS -->
                    <div class="ms-auto d-flex gap-2">

                        <?= Html::a(
                            '<i class="fas fa-arrow-left"></i> Back',
                            ['index'],
                            ['class' => 'btn btn-light btn-sm']
                        ) ?>

                        <?= Html::a(
                            '<i class="fas fa-edit"></i> Edit',
                            ['update', 'id' => $model->id],
                            ['class' => 'btn btn-warning btn-sm text-white']
                        ) ?>

                        <?= Html::a(
                            '<i class="fas fa-trash"></i> Delete',
                            ['delete', 'id' => $model->id],
                            [
                                'class' => 'btn btn-danger btn-sm',
                                'data' => [
                                    'confirm' => 'Are you sure you want to delete this user?',
                                    'method' => 'post',
                                ],
                            ]
                        ) ?>

                    </div>
                </div>


                    <!-- BODY -->
                    <div class="card-body">

                        <!-- PROFILE SUMMARY -->
                       <?php $frontendUrl = Yii::$app->params['frontendUrl']; ?>

                        <div class="d-flex align-items-center mb-4">

                            <img src="<?= $model->getAvatarUrl() ?>"
                            class="rounded-circle"
                            width="90" height="90">



                            <div>
                                <h5 class="mb-1"><?= Html::encode($model->username) ?></h5>
                                <div class="text-muted small"><?= Html::encode($model->email) ?></div>

                                <div class="mt-2">
                                    <span class="badge bg-info me-1"><?= ucfirst($model->role) ?></span>

                                    <?= $model->status == 10
                                        ? '<span class="badge bg-success">Active</span>'
                                        : '<span class="badge bg-secondary">Inactive</span>'
                                    ?>
                                </div>
                            </div>

                        </div>

                        <!-- DETAILS TABLE -->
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

                                'id',

                                [
                                    'label' => 'Username',
                                    'value' => $model->username,
                                ],

                                [
                                    'label' => 'Email',
                                    'format' => 'email',
                                    'value' => $model->email,
                                ],

                                [
                                    'label' => 'Role',
                                    'value' => ucfirst($model->role),
                                ],

                                [
                                    'label' => 'Status',
                                    'format' => 'raw',
                                    'value' => $model->status == 10
                                        ? '<span class="badge bg-success">Active</span>'
                                        : '<span class="badge bg-secondary">Inactive</span>',
                                ],

                                [
                                    'label' => 'Created At',
                                    'value' => date('d-m-Y', $model->created_at),
                                ],

                                [
                                    'label' => 'Updated At',
                                    'value' => date('d-m-Y', $model->updated_at),
                                ],
                            ],
                        ]) ?>

                    </div>

                </div>

            </div>
        </div>

    </div>
</section>
