<?php

use common\models\User;

$time = time();

return [
    [
        'id' => 1,
        'username' => 'admin',
        'email' => 'admin@test.com',
        'password_hash' => Yii::$app->security->generatePasswordHash('oldpassword'),
        'auth_key' => 'old_auth_key',
        'password_reset_token' => 'test-reset-token_' . $time,
        'role' => 'admin',
        'status' => User::STATUS_ACTIVE,
        'created_at' => $time,
        'updated_at' => $time,
    ],
    [
        'id' => 2,
        'username' => 'member.user',
        'email' => 'member@test.com',
        'password_hash' => Yii::$app->security->generatePasswordHash('member123'),
        'auth_key' => 'key2',
        'password_reset_token' => null,
        'role' => 'member',
        'status' => User::STATUS_ACTIVE,
        'created_at' => $time,
        'updated_at' => $time,
    ],
];
