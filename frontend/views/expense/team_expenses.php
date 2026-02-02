<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;
use yii\widgets\Pjax;

$columns = [
    ['class' => 'yii\grid\SerialColumn'],

    [
        'attribute' => 'username',
        'label' => 'Member Name',
        'value' => fn($model) => $model->user->username ?? 'N/A',
        'filterInputOptions' => [
            'class' => 'form-control',
            'placeholder' => 'Search name',
        ],
    ],

    [
        'attribute' => 'role',
        'label' => 'Role',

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

        'value' => fn ($model) => $model->user->role ?? '-',
    ],

    [
        'attribute' => 'category_name',
        'label' => 'Category',
        'value' => fn($model) => $model->category->name ?? '-',
        'filterInputOptions' => [
            'class' => 'form-control',
            'placeholder' => 'Category',
        ],
    ],

    [
        'attribute' => 'amount',
        'filter' => false,
        'value' => fn($model) => '₹ ' . number_format($model->amount, 2),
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
    'value' => fn ($model) =>
        $model->status === 'paid'
            ? '<span class="badge bg-success">Paid</span>'
            : '<span class="badge bg-warning text-dark">Unpaid</span>',
    ],

];

   // ACTION COLUMN

if ($isOwner) {
    $columns[] = [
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

                    <ul class='dropdown-menu dropdown-menu-end shadow-sm'>
                        <li>
                            <a class='dropdown-item'
                               href='" . Url::to(['expense/team-expense-view', 'id' => $model->id]) . "'>
                                <i class='bi bi-eye text-primary'></i> View
                            </a>
                        </li>

                        <li>
                            <a class='dropdown-item'
                               href='" . Url::to([
                                    'expense/update',
                                    'id' => $model->id,
                                    'return' => Yii::$app->request->url
                               ]) . "'>
                                <i class='bi bi-pencil-square text-warning'></i> Edit
                            </a>
                        </li>

                        <li>
                            <a class='dropdown-item text-danger'
                               href='" . Url::to([
                                    'expense/delete',
                                    'id' => $model->id,
                                    'return' => Yii::$app->request->url
                               ]) . "'
                               data-confirm='Are you sure you want to delete this expense?'
                               data-method='post'>
                                <i class='bi bi-trash'></i> Delete
                            </a>
                        </li>
                    </ul>
                </div>";
            }
        ],
        'contentOptions' => [
            'style' => 'width:70px; text-align:center;'
        ],
    ];
}
?>



<!-- =======================
     HEADER
     ======================= -->
<div class="mb-3 d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Team Expenses</h5>

    <?= Html::a('Add Expense', ['/expense/add'], [
        'class' => 'btn btn-success btn-sm'
    ]) ?>
</div>

<!-- =======================
     TEAM FILTER (OWNER)
     ======================= -->
<?php if ($isOwner): ?>
<form method="get" class="mb-3">
    <div class="row">
        <div class="col-md-4">
            <label class="form-label fw-semibold">Select Team</label>
            <select name="team_id" class="form-select" onchange="this.form.submit()">
                <option value="all" <?= $selectedTeamId === 'all' ? 'selected' : '' ?>>
                    All Teams
                </option>

                <?php foreach ($teams as $team): ?>
                    <option value="<?= $team->id ?>"
                        <?= (string)$team->id === (string)$selectedTeamId ? 'selected' : '' ?>>
                        <?= Html::encode($team->name) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
</form>
<?php endif; ?>

<!-- =======================
     GRID
     ======================= -->
<div class="card shadow-sm">
    <div class="card-body p-3">
     <?php Pjax::begin([
            'id' => 'team-member-pjax',
            'timeout' => 5000,
            'enablePushState' => false,   
            'enableReplaceState' => false,
        ]); ?>

        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel'  => $searchModel,
            'tableOptions' => [
                'class' => 'table table-bordered table-striped table-hover mb-0 align-middle'
            ],
            'layout' => "{items}\n<div class='mt-3'>{pager}</div>",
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

            'columns' => $columns,
        ]); ?>

<?php Pjax::end(); ?>

    </div>
</div>

