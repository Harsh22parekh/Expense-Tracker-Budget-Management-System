<?php
use yii\helpers\Html;

$this->title = "My Team";
?>

<div class="container mt-4">

    <div class="card shadow-sm border-0">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="bi bi-people-fill"></i> My Team</h5>
        </div>

        <div class="card-body">

            <p><strong>Team Name:</strong> <?= Html::encode($team->name) ?></p>
            <p><strong>Owner:</strong> <?= $owner->username ?> (<?= $owner->email ?>)</p>
            <p><strong>Total Members:</strong> <?= count($members) ?></p>

            <table class="table table-bordered mt-3">
                <tr>
                    <th>#</th>
                    <th>Member Name</th>
                    <th>Email</th>
                </tr>

                <?php foreach ($members as $i => $m): ?>
                    <tr>
                        <td><?= $i+1 ?></td>
                        <td><?= $m->user->username ?></td>
                        <td><?= $m->user->email ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>

        </div>
    </div>

</div>
