<?php
use yii\helpers\Html;
use yii\helpers\Url;

/** @var array $rows */
/** @var string $file */

$this->title = 'CSV Preview';
$this->params['pageTitle'] = 'Preview CSV';
?>

<div class="card p-3">
    <h5 class="mb-3">Preview Imported CSV</h5>

    <?php if (empty($rows)): ?>
        <div class="alert alert-warning">No data found in CSV file.</div>
    <?php else: ?>

        <table class="table table-bordered table-sm">
            <thead class="table-light">
            <tr>
                <th>Category</th>
                <th>Amount</th>
                <th>Description</th>
                <th>Status</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?= Html::encode($r[0] ?? '-') ?></td>
                    <td><?= Html::encode($r[1] ?? '-') ?></td>
                    <td><?= Html::encode($r[2] ?? '-') ?></td>
                    <td><?= Html::encode($r[3] ?? '-') ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

       <form action="<?= Url::to(['expense/import-bulk']) ?>" method="post">
        <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->csrfToken) ?>

        <input type="hidden" name="file_path" value="<?= Html::encode($file) ?>">

        <button class="btn btn-success">Confirm Import</button>
        <a href="<?= Url::to(['expense/import-form']) ?>" class="btn btn-outline-secondary">Cancel</a>
    </form>


    <?php endif; ?>
</div>
