<?php

use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Pjax;

$this->title = 'My Teams';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="team-member-index">

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="bi bi-people-fill"></i> <?= Html::encode($this->title) ?>
            </h4>
            <?= Html::a('<i class="bi bi-plus-circle"></i> Create Team', ['team/create'], ['class' => 'btn btn-light btn-sm']) ?>
        </div>

        <div class="card-body">

         <?php Pjax::begin([
            'id' => 'team-member-pjax',
            'timeout' => 5000,
            'enablePushState' => false,   // URL update 
            'enableReplaceState' => false,
        ]); ?>

            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'summary' => false,

                'tableOptions' => ['class' => 'table table-bordered table-hover align-middle'],

                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                    [
                        'attribute' => 'name',
                        'label' => 'Team Name',
                        'value' => fn($model) => $model->name,
                    ],

                    [
                        'attribute' => 'description',
                        'label' => 'Description',
                        'value' => fn($model) => $model->description ?: '-',
                    ],

                    [
                        'label' => 'Members',
                        'format' => 'raw',
                        'value' => function ($model) {
                            return "<span class='badge bg-primary'>" . count($model->members) . "</span>";
                        }
                    ],

                    [
                        'class' => \yii\grid\ActionColumn::class,
                        'header' => 'Actions',
                        'template' => '{actions}',
                        'buttons' => [
                            'actions' => function ($url, $model) {
                                return "
                                <div class='dropdown text-center'>
                                    <button class='btn btn-light btn-sm border-0' data-bs-toggle='dropdown'>
                                        <i class='bi bi-three-dots-vertical'></i>
                                    </button>
                                    <ul class='dropdown-menu dropdown-menu-end'>

                                        <li>
                                            <a class='dropdown-item' href='" . Url::to(['team/view', 'id' => $model->id]) . "'>
                                                <i class='bi bi-eye text-primary'></i> View
                                            </a>
                                        </li>

                                        <li>
                                            <a class='dropdown-item' href='" . Url::to(['team/update', 'id' => $model->id]) . "'>
                                                <i class='bi bi-pencil-square text-warning'></i> Edit
                                            </a>
                                        </li>

                                        <li>
                                            <a class='dropdown-item text-danger' 
                                               href='" . Url::to(['team/delete', 'id' => $model->id]) . "'
                                               data-confirm='Are you sure you want to delete this team?'
                                               data-method='post'>
                                               <i class='bi bi-trash text-danger'></i> Delete
                                            </a>
                                        </li>

                                    </ul>
                                </div>
                                ";
                            }
                        ],
                        'contentOptions' => ['style' => 'width:70px; text-align:center;']
                    ]
                ],
            ]); ?>

<?php Pjax::end(); ?>

        </div>
    </div>

</div>
