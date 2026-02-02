<?php
return [
    [
        'id' => 1,
        'username' => 'reset.user',
        'email' => 'reset@mail.com',
        'status' => 10,
        'password_hash' => Yii::$app->security->generatePasswordHash('Test1234'),
        'password_reset_token' => 'reset_token_' . time(),
        'profile_image' => null, 
        'verification_token' => null, 
    ],

    [
        'id' => 2,
        'username' => 'inactive.user',
        'email' => 'inactive@mail.com',
        'status' => 9,
        'password_hash' => Yii::$app->security->generatePasswordHash('Test1234'),
        'password_reset_token' => null,
        'verification_token' => null,
    ],
    [
        'id' => 3,
        'username' => 'test.test',
        'email' => 'test@mail.com',
        'status' => 10,
        'role' => 'owner',
        'password_hash' => Yii::$app->security->generatePasswordHash('Test1234'),
        'verification_token' => '4ch0qbfhvWwkcuWqjN8SWRq72SOw1KYT_1548675330',
    ],

    [
        'id' => 4,
        'username' => 'resend.user',
        'email' => 'resend@mail.com',
        'status' => 10,
        'password_hash' => Yii::$app->security->generatePasswordHash('Test1234'),
        'verification_token' => 'already_used_token_1548675330',
    ],
    [
        'id' => 5,
        'username' => 'same.mail',
        'email' => 'unique@mail.com',
        'status' => 10,
        'password_hash' => Yii::$app->security->generatePasswordHash('Test1234'),
        'verification_token' => 'verify_token_3',
        'password_reset_token' => 'reset_token_4',
    ],

    [
        'id' => 6,
        'username' => 'resend.success',
        'email' => 'resend_success@mail.com',
        'status' => 9, 
        'password_hash' => Yii::$app->security->generatePasswordHash('Test1234'),
        'verification_token' => 'verify_token_2',
    ],

    [
        'id' => 7,
        'username' => 'okirlin',
        'auth_key' => 'iwTNae9t34OmnK6l4vT4IeaTk-YWI2Rv',
        'password_hash' => '$2y$13$CXT0Rkle1EMJ/c1l5bylL.EylfmQ39O5JlHJVFpNn618OUS1HwaIi',
        'password_reset_token' => 't5GU9NwpuGYSfb7FEZMAxqtuz2PkEvv_' . time(),
        'created_at' => '1391885313',
        'updated_at' => '1391885313',
        'email' => 'brady.renner@rutherford.com',
    ],
    
    [
        'id' => 20,
        'username' => 'solo.member',
        'email' => 'solo.member@mail.com',   
        'status' => 10,
        'password_hash' => Yii::$app->security->generatePasswordHash('Test1234'),
        'role' => 'member',
    ],

    [
        'id' => 21,
        'username' => 'team.member',
        'email' => 'team.member@mail.com',   
        'status' => 10,
        'password_hash' => Yii::$app->security->generatePasswordHash('Test1234'),
        'role' => 'member',
    ],


];

