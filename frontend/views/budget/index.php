<?php

use common\models\Budget;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;
use yii\widgets\Pjax;

$this->title = 'Budgets';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="budget-index">

    <div class="card shadow-sm">
        <!-- CARD HEADER -->
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="bi bi-wallet2"></i> <?= Html::encode($this->title) ?>
            </h4>

            <?= Html::a(
                '<i class="bi bi-plus-circle"></i> Create Budget',
                ['create'],
                ['class' => 'btn btn-light btn-sm']
            ) ?>
        </div>

        <!-- CARD BODY -->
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

                'tableOptions' => ['class' => 'table table-bordered table-hover align-middle'],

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
                        'label' => 'Category',
                        'attribute' => 'category_name',
                        'value' => fn($model) => $model->category->name ?? '-',
                        'filter' => Html::textInput(
                            'BudgetSearch[category_name]',
                            $searchModel->category_name,
                            [
                                'class' => 'form-control',
                                'placeholder' => 'Search Category'
                            ]
                        )
                    ],

                    [
                        'label' => 'Budget Type',
                        'attribute' => 'team_id',
                        'format' => 'raw',
                        'value' => function ($model) {
                            if (empty($model->team_id)) {
                                return '<span class="badge bg-secondary">Personal</span>';
                            }

                            return '<span class="badge bg-info">
                                        Team - ' . Html::encode($model->team->name ?? 'N/A') . '
                                    </span>';
                        },
                        'filter' => Html::dropDownList(
                            'BudgetSearch[budget_type]',
                            $searchModel->budget_type ?? '',
                            [
                                'personal' => 'Personal',
                                'team'     => 'Team',
                            ],
                            [
                                'class' => 'form-control',
                                'prompt' => 'All'
                            ]
                        ),
                    ],

                 [
                    'attribute' => 'period_type',
                    'label' => 'Period',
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
                    'value' => fn ($model) => ucfirst($model->period_type),
                ],



                 [
                    'attribute' => 'start_date',
                    'label' => 'Start Date',
                    'value' => fn($model) =>
                        $model->start_date
                            ? date('d M Y', strtotime($model->start_date))
                            : '-',
                    'filter' => Html::input(
                        'date',
                        'BudgetSearch[start_from]',
                        $searchModel->start_from,
                        ['class' => 'form-control']
                    ),
                ],

                [
                    'attribute' => 'end_date',
                    'label' => 'End Date',
                    'value' => fn($model) =>
                        $model->end_date
                            ? date('d M Y', strtotime($model->end_date))
                            : '-',
                    'filter' => Html::input(
                        'date',
                        'BudgetSearch[end_to]',
                        $searchModel->end_to,
                        ['class' => 'form-control']
                    ),
                ],

                  [
                    'attribute' => 'amount',
                    'label' => 'Amount',
                    'value' => fn ($model) => '₹' . number_format($model->amount),
                    'contentOptions' => ['class' => 'fw-bold text-danger'],
                    'filter' => Html::activeInput(
                        'text',
                        $searchModel,
                        'amount',
                        [
                            'class' => 'form-control',
                            'placeholder' => 'Search Amount',
                        ]
                    ),
],


                    // ACTIONS (SAME AS TEAM MEMBER)
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'header' => 'Actions',
                        'template' => '{more}',
                        'buttons' => [
                            'more' => function ($url, $model) {
                                return "
                                <div class='dropdown text-center'>
                                    <button class='btn btn-light btn-sm border-0' data-bs-toggle='dropdown'>
                                        <i class='bi bi-three-dots-vertical'></i>
                                    </button>

                                    <ul class='dropdown-menu dropdown-menu-end'>
                                        <li>
                                            <a class='dropdown-item' href='" . Url::to(['budget/view', 'id' => $model->id]) . "'>
                                                <i class='bi bi-eye text-primary'></i> View
                                            </a>
                                        </li>

                                        <li>
                                            <a class='dropdown-item' href='" . Url::to(['budget/update', 'id' => $model->id]) . "'>
                                                <i class='bi bi-pencil-square text-warning'></i> Edit
                                            </a>
                                        </li>

                                        <li>
                                            <a class='dropdown-item text-danger'
                                               href='" . Url::to(['budget/delete', 'id' => $model->id]) . "'
                                               data-confirm='Are you sure you want to delete this budget?'
                                               data-method='post'>
                                                <i class='bi bi-trash'></i> Delete
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                                ";
                            }
                        ],
                        'contentOptions' => ['style' => 'width:70px; text-align:center;']
                    ],
                ],
            ]); ?>

<?php Pjax::end(); ?>

        </div>
    </div>

</div>
