<?php

use common\models\TeamMember;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;

$this->title = 'Team Members';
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
                                'attribute' => 'teamName',
                                'label' => 'Team Name',
                                'value' => fn($m) => $m->team->name ?? 'N/A',
                                'filter' => Html::activeTextInput($searchModel, 'teamName', [
                                    'class' => 'form-control',
                                    'placeholder' => 'Search Team'
                                ]),
                            ],

                            [
                                'attribute' => 'memberName',
                                'label' => 'Member Name',
                                'value' => fn($m) => $m->user->username ?? 'N/A',
                                'filter' => Html::activeTextInput($searchModel, 'memberName', [
                                    'class' => 'form-control',
                                    'placeholder' => 'Search Member'
                                ]),
                            ],

                            [
                                'attribute' => 'email',
                                'label' => 'Email',
                                'value' => fn($m) => $m->user->email ?? 'N/A',
                                'filter' => Html::activeTextInput($searchModel, 'email', [
                                    'class' => 'form-control',
                                    'placeholder' => 'Search Email'
                                ]),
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


                            // [
                            //     'attribute' => 'created_at',
                            //     'value' => fn($m) => date('d-m-Y', $m->created_at),
                            //     'filter' => Html::activeTextInput($searchModel, 'created_at', [
                            //         'class' => 'form-control',
                            //         'placeholder' => 'Search Date (d-m-Y)'
                            //     ]),
                            // ],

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
                                            href="' . Url::to(['team-member/view', 'id' => $model->id]) . '">
                                                <i class="fas fa-eye me-2 text-primary"></i> View
                                            </a>

                                            <a class="dropdown-item"
                                            href="' . Url::to(['team-member/update', 'id' => $model->id]) . '">
                                                <i class="fas fa-edit me-2 text-warning"></i> Edit
                                            </a>

                                            <div class="dropdown-divider"></div>

                                            <a class="dropdown-item text-danger"
                                            href="' . Url::to(['team-member/delete', 'id' => $model->id]) . '"
                                            data-method="post"
                                            data-confirm="Are you sure you want to delete this member?">
                                                <i class="fas fa-trash me-2"></i> Delete
                                            </a>

                                        </div>
                                    </div>
                                    ';
                                },
                            ],

                            'urlCreator' => function ($action, TeamMember $model) {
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
