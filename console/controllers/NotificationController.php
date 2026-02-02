<?php

namespace console\controllers;

use yii\console\Controller;
use common\models\Notification;

class NotificationController extends Controller
{
    public function actionSendPending()
    {
        echo "Sending pending notifications...\n";

        $notifications = Notification::find()
            ->where(['status' => 'pending'])
            ->all();

        foreach ($notifications as $n) {
            // fake send
            echo "Sending notification to user {$n->user_id}\n";

            $n->status = 'sent';
            $n->save(false);
        }

        echo "Done.\n";
    }
}

