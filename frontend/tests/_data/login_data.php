<?php

return [

    [
        'id' => 1,
        'username' => 'erau01',             
        'auth_key' => 'test-auth-key-1',     
        'password_hash' => Yii::$app->security->generatePasswordHash('Test1234'),
        'password_reset_token' => null,
        'email' => 'erau01@test.com',
        'status' => 10, // ACTIVE
        'created_at' => 1700000000,
        'updated_at' => 1700000000,
        'verification_token' => null,
        'role' => 'owner',
        'profile_image' => null,
        'team_id' => null,
    ],

    [
        'id' => 2,
        'username' => 'test01',
        'auth_key' => 'test-auth-key-2',
        'password_hash' => Yii::$app->security->generatePasswordHash('Test1234'),
        'password_reset_token' => null,
        'email' => 'inactive@test.com',
        'status' => 9, // INACTIVE
        'created_at' => 1700000000,
        'updated_at' => 1700000000,
        'verification_token' => 'dummy-token',
        'role' => 'member',
        'profile_image' => null,
        'team_id' => null,
    ],

    [
        'id' => 3,
        'username' => 'admin01',
        'auth_key' => 'test-auth-key-3',
        'password_hash' => Yii::$app->security->generatePasswordHash('CorrectPassword'),
        'password_reset_token' => null,
        'email' => 'admin@test.com',
        'status' => 10,
        'created_at' => 1700000000,
        'updated_at' => 1700000000,
        'verification_token' => null,
        'role' => 'member',
        'profile_image' => null,
        'team_id' => null,
    ],
];
