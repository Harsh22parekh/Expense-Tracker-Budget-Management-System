<?php

return [
    [
        'id' => 1,
        'username' => 'bayer.hudson',
        'email' => 'owner@test.com',
        'password_hash' => '$2y$13$EjaPFBnZOQsHdGuHI.xvhuDp1fHpo8hKRSk6yshqa9c5EG8s3C3lO', // password_0
        'auth_key' => 'key1',
        'status' => 10,
        'role' => 'owner',
        'created_at' => time(),
        'updated_at' => time(),
    ],
    [
        'id' => 2,
        'username' => 'member.user',
        'email' => 'member@test.com',
        'password_hash' => Yii::$app->security->generatePasswordHash('password'),
        'auth_key' => 'key2',
        'status' => 10,
        'role' => 'member',
        'created_at' => time(),
        'updated_at' => time(),
    ],
];
