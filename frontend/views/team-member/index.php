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
<div class="team-member-index">

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="fas fa-users"></i> <?= Html::encode($this->title) ?>
            </h4>
            <?= Html::a('<i class="fas fa-user-plus"></i> Add Member', ['create'], ['class' => 'btn btn-light btn-sm']) ?>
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
                        'attribute' => 'teamName',
                        'label' => 'Team',
                        'value' => fn($model) => $model->team->name ?? '-',
                        'filter' => Html::textInput('TeamMemberSearch[teamName]', $searchModel->teamName, [
                            'class' => 'form-control',
                            'placeholder' => 'Search Team'
                        ])
                    ],

                    [
                        'attribute' => 'userName',
                        'label' => 'Member Name',
                        'value' => fn($model) => $model->user->username ?? '-',
                        'filter' => Html::textInput('TeamMemberSearch[userName]', $searchModel->userName, [
                            'class' => 'form-control',
                            'placeholder' => 'Search Name'
                        ])
                    ],

                    [
                        'attribute' => 'userEmail',
                        'label' => 'Email',
                        'value' => fn($model) => $model->user->email ?? '-',
                        'filter' => Html::textInput('TeamMemberSearch[userEmail]', $searchModel->userEmail, [
                            'class' => 'form-control',
                            'placeholder' => 'Search Email'
                        ])
                    ],

                   [
                        'attribute' => 'role',
                        'label' => 'Role',
                        'format' => 'raw',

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

                        'value' => function ($model) {
                            return $model->role === 'owner'
                                ? '<span class="badge bg-primary">Owner</span>'
                                : '<span class="badge bg-success">Member</span>';
                        },
                    ],


                    [
                        'attribute' => 'created_at',
                        'label' => 'Added On',
                        'value' => fn($model) => date('d M Y', $model->created_at),
                        'filter' => false
                    ],

                    [
                        'attribute' => 'updated_at',
                        'label' => 'Updated On',
                        'value' => fn($model) => date('d M Y', $model->updated_at),
                        'filter' => false
                    ],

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
                                            <a class='dropdown-item' href='" . Url::to(['team-member/view', 'id' => $model->id]) . "'>
                                                <i class='bi bi-eye text-primary'></i> View
                                            </a>
                                        </li>

                                        <li>
                                            <a class='dropdown-item' href='" . Url::to(['team-member/update', 'id' => $model->id]) . "'>
                                                <i class='bi bi-pencil-square text-warning'></i> Edit
                                            </a>
                                        </li>

                                        <li>
                                            <a class='dropdown-item text-danger' 
                                               href='" . Url::to(['team-member/delete', 'id' => $model->id]) . "'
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
                    ],


                ],
            ]); ?>

<?php Pjax::end(); ?>

        </div>
    </div>

</div>
