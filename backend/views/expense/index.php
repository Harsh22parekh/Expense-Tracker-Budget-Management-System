<?php

use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Pjax;

$this->title = 'All Expenses';
$this->params['breadcrumbs'][] = $this->title;
?>

<section class="content">
    <div class="container-fluid">

        <div class="row">
            <div class="col-md-12">

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title" style="font-size: 22px; font-weight: 600; margin-top: 5px;">
                            <?= Html::encode($this->title) ?>
                        </h3>

                    </div>

                    <div class="card-body">

                    <?php Pjax::begin([
                            'id' => 'team-member-pjax',
                            'timeout' => 5000,
                            'enablePushState' => false,   
                            'enableReplaceState' => false,
                        ]); ?>
                        
                        <?= GridView::widget([
                            'dataProvider' => $dataProvider,
                            'filterModel'  => $searchModel,
                            'summary' => false,

                            'tableOptions' => ['class' => 'table table-bordered table-hover'],

                            'pager' => [
                                'class' => 'yii\bootstrap5\LinkPager',
                                'options' => ['class' => 'my-pagination'],
                                'linkContainerOptions' => ['class' => 'page-item'],
                                'linkOptions' => ['class' => 'page-link'],
                                'prevPageLabel' => '&lsaquo;',
                                'nextPageLabel' => '&rsaquo;',
                                'firstPageLabel' => false,
                                'lastPageLabel' => false,
                            ],

                            'columns' => [

                                ['class' => 'yii\grid\SerialColumn'],

                                [
                                    'attribute' => 'username',
                                    'label' => 'User',
                                    'value' => fn($model) => $model->user->username ?? 'N/A',
                                    'filterInputOptions' => [
                                        'class' => 'form-control',
                                        'placeholder' => 'Search User',
                                    ],
                                ],

                               [
                                    'attribute' => 'role',
                                    'label' => 'Role',
                                    'value' => fn($model) => $model->user->role ?? '-',
                                    'filter' => Html::activeDropDownList(
                                        $searchModel,
                                        'role',
                                        [
                                            'owner'  => 'Owner',
                                            'member' => 'Member',
                                        ],
                                        [
                                            'class'  => 'form-control',
                                            'prompt' => 'All',
                                        ]
                                    ),

                                ],

                                [
                                    'attribute' => 'type',
                                    'label' => 'Type',
                                    'value' => fn($model) => $model->team_id ? 'Team' : 'Personal',
                                    'filter' => Html::activeDropDownList(
                                    $searchModel,
                                    'type',
                                    [
                                        'personal' => 'Personal',
                                        'team'     => 'Team',
                                    ],
                                    [
                                        'class'  => 'form-control',
                                        'prompt' => 'All',
                                    ]
                                ),

                                ],

                               [
                                'label' => 'Category',
                                'attribute' => 'category_name', // virtual attribute
                                'value' => function ($model) {
                                    return $model->category ? $model->category->name : '-';
                                },
                                'filterInputOptions' => [
                                    'class' => 'form-control',
                                    'placeholder' => 'Category',
                                ],
                            ],

                                [
                                    'attribute' => 'amount',
                                    'value' => fn($model) => '₹ ' . number_format($model->amount, 2),
                                    'filter' => false,
                                ],

                                [
                                    'attribute' => 'date',
                                    'filterInputOptions' => [
                                        'type' => 'date',
                                        'class' => 'form-control',
                                    ],
                                ],

                                [
                                    'attribute' => 'status',
                                    'filter' => Html::activeDropDownList(
                                        $searchModel,
                                        'status',
                                        [
                                            'paid'   => 'Paid',
                                            'unpaid' => 'Unpaid',
                                        ],
                                        [
                                            'class'  => 'form-control',
                                            'prompt' => 'All',
                                        ]
                                    ),

                                    'format' => 'raw',
                                    'value' => fn($model) =>
                                        $model->status === 'paid'
                                            ? '<span class="badge bg-success">Paid</span>'
                                            : '<span class="badge bg-warning">Unpaid</span>',
                                ],

                               [
                                'class' => 'yii\grid\ActionColumn',
                                'header' => 'Actions',
                                'contentOptions' => [
                                    'style' => 'width:80px; text-align:center;',
                                ],
                                'headerOptions' => [
                                    'style' => 'width:80px; text-align:center;',
                                ],
                                'template' => '{actions}',

                                'buttons' => [

                                    'actions' => function ($url, $model) {

                                        return '
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light border-0"
                                                    type="button"
                                                    data-toggle="dropdown"
                                                    aria-haspopup="true"
                                                    aria-expanded="false">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>

                                            <div class="dropdown-menu dropdown-menu-right shadow-sm">

                                                <a class="dropdown-item"
                                                href="' . Url::to(['expense/view', 'id' => $model->id]) . '">
                                                    <i class="fas fa-eye me-2 text-primary"></i> View
                                                </a>

                                                <a class="dropdown-item"
                                                href="' . Url::to(['expense/update', 'id' => $model->id]) . '">
                                                    <i class="fas fa-edit me-2 text-warning"></i> Edit
                                                </a>

                                                <div class="dropdown-divider"></div>

                                                <a class="dropdown-item text-danger"
                                                href="' . Url::to(['expense/delete', 'id' => $model->id]) . '"
                                                data-method="post"
                                                data-confirm="Are you sure you want to delete this expense?">
                                                    <i class="fas fa-trash-alt me-2"></i> Delete
                                                </a>

                                            </div>
                                        </div>
                                        ';
                                    },
                                ],
                            ],

                            ],
                        ]); ?>

<?php Pjax::end(); ?>

                    </div>
                </div>

            </div>
        </div>

    </div>
</section>
