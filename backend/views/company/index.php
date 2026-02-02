<?php

use common\models\Company;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;

$this->title = 'Companies';
$this->params['breadcrumbs'][] = $this->title;
?>

<section class="content">
    <div class="container-fluid">

        <div class="row">
            <div class="col-md-12">

                <div class="card shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center">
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
                            'filterModel' => $searchModel,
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
                                        'attribute' => 'name',
                                        'filterInputOptions' => [
                                            'class' => 'form-control',
                                            'placeholder' => 'Search Company Name',
                                        ],
                                    ],

                                    [
                                        'label' => 'Owner',
                                        'attribute' => 'owner',
                                        'value' => fn ($model) => $model->owner->username ?? '-',
                                        'filterInputOptions' => [
                                            'class' => 'form-control',
                                            'placeholder' => 'Search Owner',
                                        ],
                                    ],

                                    [
                                        'attribute' => 'address',
                                        'format' => 'ntext',
                                        'filterInputOptions' => [
                                            'class' => 'form-control',
                                            'placeholder' => 'Search Address',
                                        ],
                                    ],

                                    [
                                        'attribute' => 'phone',
                                        'filterInputOptions' => [
                                            'class' => 'form-control',
                                            'placeholder' => 'Search Phone',
                                        ],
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
                                                        href="' . Url::to(['company/view', 'id' => $model->id]) . '"
                                                        data-pjax="0">
                                                            <i class="fas fa-eye me-2 text-primary"></i> View
                                                        </a>

                                                        <a class="dropdown-item"
                                                        href="' . Url::to(['company/update', 'id' => $model->id]) . '">
                                                            <i class="fas fa-edit me-2 text-warning"></i> Edit
                                                        </a>

                                                        <div class="dropdown-divider"></div>

                                                        <a class="dropdown-item text-danger"
                                                        href="' . Url::to(['company/delete', 'id' => $model->id]) . '"
                                                        data-method="post"
                                                        data-confirm="Are you sure you want to delete this company?"
                                                        data-pjax="0">
                                                            <i class="fas fa-trash-alt me-2"></i> Delete
                                                        </a>

                                                    </div>
                                                </div>
                                                ';
                                            },
                                        ],

                                        'urlCreator' => function ($action, Company $model) {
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
