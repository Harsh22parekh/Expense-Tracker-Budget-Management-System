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
<div class="team-member-view">

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0"><?= Html::encode($this->title) ?></h4>
        </div>

        <div class="card-body">

            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [

                    [
                        'label' => 'Team Name',
                        'value' => $model->team->name ?? '-',
                    ],

                    [
                        'label' => 'Member Name',
                        'value' => $model->user->username ?? '-',
                    ],

                    [
                        'label' => 'Email',
                        'value' => $model->user->email ?? '-',
                    ],

                    [
                        'attribute' => 'role',
                        'label' => 'Role',
                        'value' => ucfirst($model->role),
                    ],

                    [
                        'attribute' => 'created_at',
                        'label' => 'Added On',
                        'value' => date('d-m-Y h:i A', $model->created_at),
                    ],

                    [
                        'attribute' => 'updated_at',
                        'label' => 'Updated On',
                        'value' => date('d-m-Y h:i A', $model->updated_at),
                    ],
                ],
                'options' => ['class' => 'table table-bordered table-striped'],
            ]) ?>

        </div>

        <div class="card-footer">
            <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Delete', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Are you sure you want to remove this member?',
                    'method' => 'post',
                ],
            ]) ?>
            <?= Html::a('Back to List', ['index'], ['class' => 'btn btn-secondary']) ?>
        </div>

    </div>

</div>
