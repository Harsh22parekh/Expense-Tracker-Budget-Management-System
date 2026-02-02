<?php
use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = "Edit Expense";
$this->params['pageTitle'] = "Edit Expense";

/*
$teams           → owner ki teams (controller se aani chahiye)
$isOwner         → true / false
$selectedTeamId  → current team_id (or null for personal)
*/
?>

<div class="container mt-4">

    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Edit Expense</h3>
        </div>

        <div class="card-body">

            <?php $form = ActiveForm::begin([
                'options' => ['enctype' => 'multipart/form-data'],
                'fieldConfig' => [
                    'errorOptions' => ['class' => 'text-danger'],
                    'template' => "{label}\n{input}\n{error}",
                ]
            ]); ?>

            <div class="row">

                     <!-- OWNER: Expense Type + Team -->
                <?php if ($isOwner): ?>

                    <div class="col-12 mb-3">
                        <?= $form->field($model, 'expense_type')->dropDownList([
                            'personal' => 'Personal Expense',
                            'team'     => 'Team Expense',
                        ], [
                            'prompt' => 'Select Expense Type',
                            'id' => 'expense-type'
                        ])->label('Expense Type') ?>
                    </div>

                    <div class="col-12 mb-3" id="team-select" style="display:none;">
                        <?= $form->field($model, 'team_id')
                            ->dropDownList(
                                \yii\helpers\ArrayHelper::map($teams, 'id', 'name'),
                                ['prompt' => 'Select Team']
                            )
                            ->label('Team') ?>
                    </div>

                <?php endif; ?>

                <!-- Amount -->
                <div class="col-12 mb-3">
                    <?= $form->field($model, 'amount')->textInput([
                        'type' => 'number',
                        'step' => '0.01'
                    ]) ?>
                </div>

                <!-- Category -->
               <?= $form->field($model, 'new_category')->textInput([
                    'placeholder' => 'Enter category'
                ]) ?>


                <!-- Date -->
                <div class="col-12 mb-3">
                    <?= $form->field($model, 'date')->input('date') ?>
                </div>

                <!-- Status -->
                <div class="col-12 mb-3">
                    <?= $form->field($model, 'status')->dropDownList([
                        'paid' => 'Paid',
                        'unpaid' => 'Unpaid'
                    ], ['prompt' => 'Select Status']) ?>
                </div>

                <!-- Description -->
                <div class="col-12 mb-3">
                    <?= $form->field($model, 'description')->textarea(['rows' => 3]) ?>
                </div>

                <!-- Existing Receipt -->
                <div class="col-12 mb-3">
    <label class="form-label fw-bold">Existing Receipt(s):</label><br>

    <?php
    if (!empty($oldReceipt)) {

        $files = json_decode($oldReceipt, true);
        if (!is_array($files)) {
            $files = [$oldReceipt];
        }

        foreach ($files as $index => $file) {

            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

            echo "<div class='receipt-box position-relative d-inline-block me-3 mb-3'>";

            // DELETE ICON (TOP RIGHT)
            echo Html::a(
                '&times;',
                [
                    'expense/delete-receipt',
                    'id' => $model->id,
                    'index' => $index,
                    'return' => Yii::$app->request->url
                ],
                [
                    'class' => 'receipt-delete',
                    'title' => 'Delete receipt',
                    'data' => [
                        'confirm' => 'Delete this receipt?',
                        'method' => 'post'
                    ]
                ]
            );

           // IMAGE
            if (in_array($ext, ['jpg','jpeg','png','webp'])) {
                echo "<img src='/$file' class='receipt-img'>";
            }
            // PDF
            elseif ($ext === 'pdf') {
                echo "
                    <a href='/$file' target='_blank' class='receipt-pdf'>
                        <i class='bi bi-file-earmark-pdf-fill'></i>
                        <div class='small mt-1'>PDF</div>
                    </a>
                ";
            }
            echo "</div>";
            }

            } else {
                echo '<p class="text-muted">No receipt uploaded.</p>';
            }
            ?>
        </div>

                <!-- Upload New Receipt -->
               <div class="col-12 mb-3">
                <?= $form->field($model, 'receiptFile[]')->fileInput([
                    'multiple' => true,
                    'style' => 'padding:8px; border:1px solid #ced4da; border-radius:6px; width:100%;'
                ])->label("Upload New Receipt(s)") ?>

            </div>

            </div>

           <?php
        $returnUrl = Yii::$app->request->get('return')
            ?? Url::to(['expense/list']);
        ?>

        <div class="card-footer mt-3">
            <button class="btn btn-success">Update Expense</button>
            <a href="<?= Html::encode($returnUrl) ?>"
            class="btn btn-outline-secondary">
                Cancel
            </a>
        </div>


            <?php ActiveForm::end(); ?>

        </div>
    </div>
</div>



