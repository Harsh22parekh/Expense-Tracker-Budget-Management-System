<?php
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Pjax;

$this->title = 'Expenses';
$this->params['pageTitle'] = 'Expenses';
?>

<div class="mb-3 d-flex justify-content-between align-items-center">
    <h5>All My Expenses</h5>
    <div>
        <a href="<?= Url::to(['expense/add']) ?>" class="btn btn-success btn-sm">
            Add Expense
        </a>
        <a href="<?= Url::to(['expense/import-form']) ?>" class="btn btn-outline-primary btn-sm">
            Import CSV
        </a>
    </div>
</div>

    <?php Pjax::begin([
            'id' => 'team-member-pjax',
            'timeout' => 5000,
            'enablePushState' => false,   
            'enableReplaceState' => false,
        ]); ?>


<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel'  => $searchModel,

    'tableOptions' => ['class' => 'table table-bordered table-striped'],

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
            'attribute' => 'date',
            'filterInputOptions' => [
                'class' => 'form-control',
                'type'  => 'date'
            ],
        ],

        [
            'attribute' => 'amount',
            'value' => fn($model) => '₹ ' . number_format($model->amount, 2),
            'filter' => false,
        ],


        [
            'attribute' => 'category_name',
            'label' => 'Category',
            'value' => function ($model) {
                return $model->category ? $model->category->name : '-';
            },
            'filterInputOptions' => [
                'class' => 'form-control',
                'placeholder' => 'Category'
            ],
        ],

        [
            'attribute' => 'description',
            'filter' => false,
            'value' => fn($model) => $model->description ?: '-',
        ],

        [
            'attribute' => 'status',
            'label' => 'Status',
            'format' => 'raw',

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

            'value' => function ($model) {
                return $model->status === 'paid'
                    ? '<span class="badge bg-success">Paid</span>'
                    : '<span class="badge bg-warning text-dark">Unpaid</span>';
            },
        ],


        [
    'label' => 'Receipt',
    'format' => 'raw',
    'value' => function ($model) {

        if (empty($model->receipt)) {
            return '<span class="text-muted">-</span>';
        }

        $files = json_decode($model->receipt, true);
        if (!is_array($files)) {
            $files = [$model->receipt];
        }

        $count = count($files);

        // SINGLE RECEIPT
        if ($count === 1) {
            return Html::a(
                '<i class="bi bi-eye"></i> View',
                '/' . $files[0],
                [
                    'target' => '_blank',
                    'class'  => 'btn btn-sm btn-outline-primary'
                ]
            );
        }

        // MULTIPLE RECEIPTS
        return Html::a(
            '<i class="bi bi-paperclip"></i> View (' . $count . ')',
            ['expense/view', 'id' => $model->id],
            [
                'class' => 'btn btn-sm btn-outline-primary',
                'title' => 'View all receipts'
            ]
        );
    },
    'contentOptions' => [
        'style' => 'width:120px; text-align:center;'
    ],
],

    [
    'class' => 'yii\grid\ActionColumn',
    'header' => 'Actions',
    'template' => '{actions}',
    'contentOptions' => [
        'style' => 'width:80px; text-align:center;',
    ],
    'headerOptions' => [
        'style' => 'width:80px; text-align:center;',
    ],
    'buttons' => [

        'actions' => function ($url, $model) {

            return '
            <div class="dropdown">
                <button class="btn btn-sm btn-light border-0"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                    <i class="bi bi-three-dots-vertical"></i>
                </button>

                <ul class="dropdown-menu dropdown-menu-end shadow-sm">

                    <li>
                        <a class="dropdown-item"
                        href="' . Url::to(['expense/view', 'id' => $model->id]) . '">
                            <i class="bi bi-eye me-2 text-primary"></i> View
                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item"
                        href="' . Url::to([
                                'expense/update',
                                'id' => $model->id,
                                'return' => Yii::$app->request->url
                        ]) . '">
                            <i class="bi bi-pencil-square me-2 text-warning"></i> Edit
                        </a>
                    </li>

                    <li><hr class="dropdown-divider"></li>

                    <li>
                        <a class="dropdown-item text-danger"
                           href="' . Url::to([
                                'expense/delete',
                                'id' => $model->id,
                                'return' => Yii::$app->request->url
                           ]) . '"
                           data-method="post"
                           data-confirm="Are you sure you want to delete this expense?">
                            <i class="bi bi-trash me-2"></i> Delete
                        </a>
                    </li>

                </ul>
            </div>
            ';
        },
    ],
    'contentOptions' => [
        'style' => 'width:70px; text-align:center;'
    ],
],

    ],
]); ?>
<?php Pjax::end(); ?>