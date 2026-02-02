<?php

use yii\grid\GridView;
use yii\helpers\Html;
use yii\widgets\Pjax;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var common\models\BudgetSearch1 $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'All Budgets';
$this->params['breadcrumbs'][] = $this->title;
?>

<section class="content">
    <div class="container-fluid">

        <div class="row">
            <div class="col-md-12">

                <div class="card shadow-sm border-0">

                    <!-- HEADER -->
                    <div class="card-header bg-white border-bottom">
                        <h4 class="mb-0 fw-semibold">
                            <?= Html::encode($this->title) ?>
                        </h4>
                    </div>

                    <!-- BODY -->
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
                            'summary'      => false,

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

                                /* OWNER */
                                [
                                    'label' => 'Created By',
                                    'attribute' => 'owner_name',
                                    'value' => fn ($model) => $model->owner->username ?? '-',
                                    'filterInputOptions' => [
                                        'class' => 'form-control',
                                        'placeholder' => 'Search User',
                                    ],
                                ],

                                /* TYPE */
                                    [
                                'label' => 'Type',
                                'attribute' => 'budget_type',
                                'contentOptions' => [
                                    'style' => 'min-width:180px;',
                                ],
                                'filterOptions' => [
                                    'style' => 'min-width:180px;',
                                ],
                                'value' => fn ($model) =>
                                    $model->team_id
                                        ? 'Team (' . ($model->team->name ?? '-') . ')'
                                        : 'Personal',
                                'filter' => Html::activeDropDownList(
                                    $searchModel,
                                    'budget_type',
                                    [
                                        'personal' => 'Personal',
                                        'team'     => 'Team',
                                    ],
                                    [
                                        'class'  => 'form-control w-100', 
                                        'prompt' => 'All',
                                    ]
                                ),
                            ],


                                /* CATEGORY */
                                [
                                    'attribute' => 'category_name',
                                    'label' => 'Category',
                                    'value' => fn ($model) => $model->category->name ?? '-',
                                    'filterInputOptions' => [
                                        'class' => 'form-control',
                                        'placeholder' => 'Category',
                                    ],
                                ],

                                /* PERIOD */
                               [
                                'attribute' => 'period_type',
                                'label' => 'Period',
                                'value' => fn ($model) => ucfirst($model->period_type),
                                'filter' => Html::activeDropDownList(
                                    $searchModel,
                                    'period_type',
                                    [
                                        'monthly'   => 'Monthly',
                                        'quarterly' => 'Quarterly',
                                        'annual'    => 'Annual',
                                    ],
                                    [
                                        'class'  => 'form-control',
                                        'prompt' => 'All', 
                                    ]
                                ),
                            ],


                                /* AMOUNT */
                               [
                                    'attribute' => 'amount',
                                    'label' => 'Amount',
                                    'format' => 'raw',
                                    'value' => fn ($model) =>
                                        '<span class="fw-bold text-danger">₹ ' .
                                        number_format($model->amount, 2) .
                                        '</span>',
                                    'contentOptions' => [
                                        'class' => 'text-end',
                                        'style' => 'white-space:nowrap;',
                                    ],
                                    'filterInputOptions' => [
                                        'class' => 'form-control',
                                        'placeholder' => 'Seach Amount',
                                    ],
                                ],


                                /* START DATE */
                                [
                                    'attribute' => 'start_date',
                                    'value' => fn ($model) =>
                                        $model->start_date
                                            ? date('d M Y', strtotime($model->start_date))
                                            : '-',
                                    'filterInputOptions' => [
                                        'type'  => 'date',
                                        'class' => 'form-control',
                                    ],
                                ],

                                /* END DATE */
                                [
                                    'attribute' => 'end_date',
                                    'value' => fn ($model) =>
                                        $model->end_date
                                            ? date('d M Y', strtotime($model->end_date))
                                            : '-',
                                    'filterInputOptions' => [
                                        'type'  => 'date',
                                        'class' => 'form-control',
                                    ],
                                ],

                                /* ACTION */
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
                                            href="' . Url::to(['budget/view', 'id' => $model->id]) . '">
                                                <i class="fas fa-eye me-2 text-primary"></i> View
                                            </a>

                                            <a class="dropdown-item"
                                            href="' . Url::to(['budget/update', 'id' => $model->id]) . '">
                                                <i class="fas fa-edit me-2 text-warning"></i> Edit
                                            </a>

                                            <div class="dropdown-divider"></div>

                                            <a class="dropdown-item text-danger"
                                            href="' . Url::to(['budget/delete', 'id' => $model->id]) . '"
                                            data-method="post"
                                            data-confirm="Are you sure you want to delete this budget?">
                                                <i class="fas fa-trash me-2"></i> Delete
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
