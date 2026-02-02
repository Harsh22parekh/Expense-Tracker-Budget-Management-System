<?php
return [
    'id' => 'app-frontend-tests',
    'components' => [
        'assetManager' => [
            'basePath' => __DIR__ . '/../web/assets',
        ],
        'urlManager' => [
            'showScriptName' => true,
        ],
        'request' => [
            'cookieValidationKey' => 'test',
            'enableCsrfValidation' => false,
        ],
        'mailer' => [
            'messageClass' => \yii\symfonymailer\Message::class,
            'useFileTransport' => true,
        ],
        'user' => [
        'identityClass' => 'common\models\User',
        'enableAutoLogin' => false,
        'loginUrl' => null, 
         'enableSession' => true,        // REQUIRED
            'enableAutoLogin' => true,
    ],
    'session' => [
            'class' => yii\web\Session::class, // REQUIRED
        ],
    ],
];
