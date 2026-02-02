<?php

use common\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;

$this->title = 'Users';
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

                        <div class="card-tools">
                            <?= Html::a('Create User', ['create'], ['class' => 'btn btn-success btn-sm']) ?>
                        </div>
                    </div>

                    <div class="card-body">

                    <?php Pjax::begin([
                            'id' => 'user-pjax',
                            'timeout' => 5000,
                            'enablePushState' => false,   
                            'enableReplaceState' => false,
                        ]); ?>

                    <?php echo Html::beginForm(
                    ['index'],
                        'get',
                        [
                            'data-pjax' => 1,
                            'id' => 'pageSizeForm',
                        ]
                    ); ?>

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <label class="me-2 fw-semibold">Show</label>

                        <?= Html::dropDownList(
                        'per-page',
                        Yii::$app->request->get('per-page', 10),
                        [
                            10  => '10',
                            25  => '25',
                            50  => '50',
                            100 => '100',
                        ],
                        [
                            'class' => 'form-select form-select-sm d-inline-block w-auto',
                            'onchange' => '
                                $.pjax.reload({
                                    container: "#user-pjax",
                                    url: "' . Url::to(['index']) . '",
                                    data: { "per-page": this.value },
                                    push: false,
                                    replace: false
                                });
                            ',
                        ]
                    ) ?>

                            <span class="ms-2">entries</span>
                        </div>
                    </div>

                    <?php echo Html::endForm(); ?>

                        <?= GridView::widget([
                            'dataProvider' => $dataProvider,
                            'filterModel' => $searchModel,
                            'summary' => false,

                            'tableOptions' => ['class' => 'table table-bordered table-hover'],

                            // pagination style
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
                                        'label' => 'User',
                                        'format' => 'raw',
                                        'attribute' => 'username',
                                        'value' => function ($model) {
                                            /** @var \common\models\User $model */
                                            return Html::tag('div',
                                                Html::img(
                                                    $model->getAvatarUrl(),
                                                    [
                                                        'width' => 32,
                                                        'height' => 32,
                                                        'class' => 'rounded-circle me-2',
                                                        'style' => 'object-fit:cover;',
                                                    ]
                                                )
                                                . Html::encode($model->username),
                                                ['class' => 'd-flex align-items-center']
                                            );
                                        },
                                        'filterInputOptions' => [
                                            'class' => 'form-control form-control-sm',
                                            'placeholder' => 'Username',
                                        ],
                                    ],


                                    [
                                        'attribute' => 'email',
                                        'format' => 'email',
                                        'filterInputOptions' => [
                                            'class' => 'form-control form-control-sm',
                                            'placeholder' => 'Email',
                                        ],
                                    ],

                                    [
                                        'attribute' => 'role',
                                        'filter' => Html::activeDropDownList(
                                            $searchModel,
                                            'role',
                                            [
                                                'owner'  => 'Owner',
                                                'member' => 'Member',
                                                'admin'  => 'Admin',
                                            ],
                                            [
                                                'class'  => 'form-control form-control-sm',
                                                'prompt' => 'All',
                                            ]
                                        ),
                                    ],

                                    [
                                        'attribute' => 'created_at',
                                        'value' => fn ($model) => date('d-m-Y', $model->created_at),
                                        'filter' => Html::activeInput(
                                            'date',
                                            $searchModel,
                                            'created_at',
                                            ['class' => 'form-control form-control-sm']
                                        ),
                                        'enableSorting' => false,
                                    ],

                                    [
                                        'attribute' => 'updated_at',
                                        'value' => fn ($model) => date('d-m-Y', $model->updated_at),
                                        'filter' => Html::activeInput(
                                            'date',
                                            $searchModel,
                                            'updated_at',
                                            ['class' => 'form-control form-control-sm']
                                        ),
                                        'enableSorting' => false,
                                    ],

                                   [
                                    'class' => ActionColumn::class,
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
                                                    href="' . Url::to(['user/view', 'id' => $model->id]) . '">
                                                        <i class="fas fa-eye me-2 text-primary"></i> View
                                                    </a>

                                                    <a class="dropdown-item"
                                                    href="' . Url::to(['user/update', 'id' => $model->id]) . '">
                                                        <i class="fas fa-edit me-2 text-warning"></i> Edit
                                                    </a>

                                                    <div class="dropdown-divider"></div>

                                                    <a class="dropdown-item text-danger"
                                                    href="' . Url::to(['user/delete', 'id' => $model->id]) . '"
                                                    data-method="post"
                                                    data-confirm="Are you sure you want to delete this user?">
                                                        <i class="fas fa-trash me-2"></i> Delete
                                                    </a>

                                                </div>
                                            </div>
                                            ';
                                        },
                                    ],

                                    'urlCreator' => function ($action, User $model) {
                                        return Url::to([$action, 'id' => $model->id]);
                                    },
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
