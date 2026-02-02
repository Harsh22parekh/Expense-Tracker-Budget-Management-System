<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use common\models\Category;

$this->title = 'Add Expense';
$this->params['pageTitle'] = 'Add Expense';
?>

<div class="container mt-4">

    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Add Expense</h3>
        </div>

        <div class="card-body">

            <?php $form = ActiveForm::begin([
                'id' => 'expense-form',
                'options' => ['enctype'=>'multipart/form-data'],
                'fieldConfig' => [
                    'errorOptions' => ['class' => 'text-danger'],
                    'template' => "{label}\n{input}\n{error}",
                ]
            ]); ?>

            <div class="row">

            <?php if (Yii::$app->user->identity->role === 'owner'): ?>

            <!-- Expense Type -->
            <div class="col-12 mb-3">
                <?= $form->field($model, 'expense_type')->dropDownList([
                    'personal' => 'Personal Expense',
                    'team'     => 'Team Expense',
                ], ['prompt' => 'Select Expense Type', 'id' => 'expense-type']) ?>
            </div>

            <!-- Team Dropdown -->
            <div class="col-12 mb-3" id="team-select" style="display:none;">
                <?= $form->field($model, 'team_id')->dropDownList(
                    \yii\helpers\ArrayHelper::map($teams, 'id', 'name'),
                    ['prompt' => 'Select Team']
                ) ->label('Team') ?>
            </div>

        <?php endif; ?>


                <!-- Amount -->
                <div class="col-12 mb-3">
                    <?= $form->field($model, 'amount')->textInput(['type'=>'number','step'=>'0.01']) ?>
                </div>

                <!-- Category -->
                <div class="col-12 mb-3">
                    <?= $form->field($model, 'new_category')->textInput([
                        'placeholder' => 'Enter category (e.g. Food, Petrol, Rent)'
                    ]) ?>
                </div>

                <!-- Date -->
                <div class="col-12 mb-3">
                    <?= $form->field($model, 'date')->input('date') ?>
                </div>

                <!-- Status -->
                <div class="col-12 mb-3">
                    <?= $form->field($model, 'status')->dropDownList([
                        'paid'=>'Paid',
                        'unpaid'=>'Unpaid'
                    ], ['prompt'=>'Select Status']) ?>
                </div>

                <!-- Description -->
                <div class="col-12 mb-3">
                    <?= $form->field($model, 'description')->textarea(['rows'=>3]) ?>
                </div>

               <!-- Receipt Files -->
                <div class="col-12 mb-3 mt-2">
                    <?= $form->field($model, 'receiptFile[]')->fileInput([
                        'multiple' => true,
                        'style' => 'padding:8px; border:1px solid #ced4da; border-radius:6px; width:100%;'
                    ])->label("Receipt Files", ['style' => 'font-weight:600;']) ?>
                </div>


            </div>

            <div class="card-footer mt-3">
                <button class="btn btn-success">Save Expense</button>
                <a href="<?= Url::to(['expense/list']) ?>" class="btn btn-outline-secondary">Cancel</a>
            </div>

            <?php ActiveForm::end(); ?>

        </div>
    </div>
</div>
<?php
$js = <<<JS
$('#expense-type').change(function () {
    if ($(this).val() === 'team') {
        $('#team-select').show();
    } else {
        $('#team-select').hide();
    }
});
JS;
$this->registerJs($js);
?>
