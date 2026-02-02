<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

/** @var yii\web\View $this */
/** @var common\models\Budget $model */
/** @var array $teams */

$this->title = $model->isNewRecord ? 'Add Budget' : 'Update Budget';
$this->params['pageTitle'] = $this->title;

// detect budget type (for update)
$budgetType = empty($model->team_id) ? 'personal' : 'team';
?>

<div class="container mt-4">
    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white">
            <h3 class="mb-0"><?= Html::encode($this->title) ?></h3>
        </div>

        <?php $form = ActiveForm::begin([
            'fieldConfig' => [
                'errorOptions' => ['class' => 'text-danger'],
                'template' => "{label}\n{input}\n{error}",
            ]
        ]); ?>

        <div class="card-body">
            <div class="row">

            <?php if (Yii::$app->user->identity->role === 'owner'): ?>

                <!-- BUDGET TYPE -->
                <div class="col-12 mb-3">
                    <label class="form-label">Budget Type</label>
                    <select id="budget-type" class="form-control">
                        <option value="personal" <?= $budgetType === 'personal' ? 'selected' : '' ?>>
                            Personal Budget
                        </option>
                        <option value="team" <?= $budgetType === 'team' ? 'selected' : '' ?>>
                            Team Budget
                        </option>
                    </select>
                </div>

                <!-- TEAM DROPDOWN -->
                <div class="col-12 mb-3" id="team-dropdown" style="display:none;">
                    <?= $form->field($model, 'team_id')->dropDownList(
                        ArrayHelper::map($teams ?? [], 'id', 'name'),
                        ['prompt' => 'Select Team']
                    ) ?>
                </div>

            <?php endif; ?>

                <!-- CATEGORY -->
                <div class="col-12 mb-3" id="category-dropdown">
                    <?= $form->field($model, 'category_id')->dropDownList(
                        ArrayHelper::map($categories, 'id', 'name'),
                        ['prompt' => 'Select Category']
                    ) ?>

                    <button type="button" id="add-new-category"
                        class="btn btn-link p-0 text-primary fw-semibold">
                        <i class="bi bi-plus-circle"></i> Add new category
                    </button>
                </div>

                <!-- NEW CATEGORY -->
                <div class="col-12 mb-3" id="new-category-input" style="display:none;">
                    <div class="border rounded p-3 bg-light">
                        <?= $form->field($model, 'new_category')->textInput([
                            'placeholder' => 'Enter new category name'
                        ]) ?>

                        <button type="button" id="back-to-dropdown"
                            class="btn btn-link p-0 text-secondary fw-semibold">
                            <i class="bi bi-arrow-left"></i> Select existing category
                        </button>
                    </div>
                </div>

                <!-- PERIOD -->
                <div class="col-12 mb-3">
                    <?= $form->field($model, 'period_type')->dropDownList([
                        'monthly'   => 'Monthly',
                        'quarterly' => 'Quarterly',
                        'annual'    => 'Annual',
                    ], ['prompt' => 'Select Period']) ?>
                </div>

                <!-- DATES -->
                <div class="col-12 mb-3">
                    <?= $form->field($model, 'start_date')->input('date') ?>
                </div>

                <div class="col-12 mb-3">
                    <?= $form->field($model, 'end_date')->input('date') ?>
                </div>

                <!-- AMOUNT -->
                <div class="col-12 mb-3">
                    <?= $form->field($model, 'amount')->input('number', [
                        'step' => '0.01'
                    ]) ?>
                </div>

            </div>
        </div>

        <div class="card-footer d-flex gap-2">
            <?= Html::submitButton(
                '<i class="bi bi-check-circle"></i> Save Budget',
                ['class' => 'btn btn-success']
            ) ?>

            <?= Html::a(
                '<i class="bi bi-x-circle"></i> Cancel',
                ['index'],
                ['class' => 'btn btn-outline-secondary']
            ) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>

<?php
$js = <<<JS
// CATEGORY TOGGLE
$('#add-new-category').on('click', function () {
    $('#category-dropdown').hide();
    $('#new-category-input').fadeIn(200);
});

$('#back-to-dropdown').on('click', function () {
    $('#new-category-input').hide();
    $('#category-dropdown').fadeIn(200);
    $('#budget-new_category').val('');
});

// BUDGET TYPE TOGGLE
$('#budget-type').on('change', function () {
    if ($(this).val() === 'team') {
        $('#team-dropdown').slideDown(200);
    } else {
        $('#team-dropdown').slideUp(200);
        $('#budget-team_id').val('');
    }
});

// init on load
$('#budget-type').trigger('change');
JS;

$this->registerJs($js);
?>
