<?php

use common\models\Company;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;
use yii\grid\ActionColumn;
use yii\widgets\Pjax;

$this->title = 'Companies';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="company-index">

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="bi bi-building"></i> <?= Html::encode($this->title) ?>
            </h4>

            <?= Html::a('<i class="bi bi-plus-circle"></i> Create Company', ['create'], [
                'class' => 'btn btn-light btn-sm'
            ]) ?>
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
                'tableOptions' => ['class' => 'table table-bordered table-hover'],

                'columns' => [

                    ['class' => 'yii\grid\SerialColumn'],

                    [
                        'attribute' => 'name',
                        'label' => 'Company Name',
                        'filter' => Html::textInput('CompanySearch[name]', $searchModel->name, [
                            'class' => 'form-control',
                            'placeholder' => 'Search Company'
                        ]),
                    ],

                    [
                        'attribute' => 'owner_id',
                        'label' => 'Owner',
                        'value' => fn($model) => $model->owner->username ?? '-',
                        'filter' => false
                    ],

                    [
                        'attribute' => 'phone',
                        'label' => 'Phone',
                        'filter' => Html::textInput('CompanySearch[phone]', $searchModel->phone, [
                            'class' => 'form-control',
                            'placeholder' => 'Search Phone'
                        ]),
                    ],

                    [
                        'attribute' => 'address',
                        'label' => 'Address',
                        'format' => 'ntext',
                        'filter' => Html::textInput('CompanySearch[address]', $searchModel->address, [
                            'class' => 'form-control',
                            'placeholder' => 'Search Address'
                        ]),
                    ],

                    [
                        'class' => ActionColumn::class,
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
                                            <a class='dropdown-item' href='" . Url::to(['view', 'id' => $model->id]) . "'>
                                                <i class='bi bi-eye text-primary'></i> View
                                            </a>
                                        </li>

                                        <li>
                                            <a class='dropdown-item' href='" . Url::to(['update', 'id' => $model->id]) . "'>
                                                <i class='bi bi-pencil-square text-warning'></i> Edit
                                            </a>
                                        </li>

                                        <li>
                                            <a class='dropdown-item text-danger'
                                               href='" . Url::to(['delete', 'id' => $model->id]) . "'
                                               data-confirm='Are you sure you want to delete this company?'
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
                    ],

                ],
            ]); ?>

<?php Pjax::end(); ?>

        </div>
    </div>

</div>
