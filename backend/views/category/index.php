<?php

use common\models\Category;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var backend\models\CategorySearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Categories';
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
                        'id' => 'category-pjax',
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
                                    'attribute' => 'ownerName',
                                    'value' => fn ($model) => $model->owner->username ?? '-',
                                    'filterInputOptions' => [
                                        'class' => 'form-control',
                                        'placeholder' => 'Search User',
                                    ],
                                ],


                                /* NAME */
                                [
                                    'attribute' => 'name',
                                    'label' => 'Category Name',
                                    'value' => fn ($model) => $model->name,
                                    'filterInputOptions' => [
                                        'class' => 'form-control',
                                        'placeholder' => 'Seacrh Category Name',
                                    ],
                                ],

                                /* CREATED AT */
                                [
                                    'attribute' => 'created_at',
                                    'value' => fn ($model) => date('d-m-Y', $model->created_at),
                                    'filter' => Html::activeInput(
                                        'date',
                                        $searchModel,
                                        'created_at',
                                        [
                                            'class' => 'form-control',
                                            'placeholder' => 'Select Date',
                                        ]
                                    ),
                                    'enableSorting' => false,
                                ],

                                /* ACTION */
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
                                                href="' . Url::to(['category/view', 'id' => $model->id]) . '">
                                                    <i class="fas fa-eye me-2 text-primary"></i> View
                                                </a>

                                                <a class="dropdown-item"
                                                href="' . Url::to(['category/update', 'id' => $model->id]) . '">
                                                    <i class="fas fa-edit me-2 text-warning"></i> Edit
                                                </a>

                                                <div class="dropdown-divider"></div>

                                                <a class="dropdown-item text-danger"
                                                href="' . Url::to(['category/delete', 'id' => $model->id]) . '"
                                                data-method="post"
                                                data-confirm="Are you sure you want to delete this category?">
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
