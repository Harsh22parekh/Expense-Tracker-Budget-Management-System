<?php

return [
    'id' => 'app-backend-tests',

    'basePath' => dirname(__DIR__),
    'controllerNamespace' => 'backend\controllers',
    'layout' => 'test',

    'aliases' => [
        '@backend'  => dirname(__DIR__),
        '@common'   => dirname(__DIR__) . '/../common',
        '@frontend' => dirname(__DIR__) . '/../frontend',
    ],

    'params' => [
        'frontendUrl' => 'http://localhost',
        'user.passwordResetTokenExpire' => 3600,
    ],
    
    'components' => [

        /* =========================
         * REQUEST
         * ========================= */
        'request' => [
            'cookieValidationKey' => 'test',
            'enableCsrfValidation' => false,
        ],

        /* =========================
         * DATABASE
         * ========================= */
        'db' => require __DIR__ . '/../../common/config/test-local.php',

        /* =========================
         * USER
         * ========================= */
        'user' => [
            'identityClass' => 'common\models\User',
            'enableAutoLogin' => false,
            'enableSession' => true,
        ],

        /* =========================
         * ASSET MANAGER (DISABLE ASSETS)
         * ========================= */
        'assetManager' => [
            'basePath' => __DIR__ . '/../web/assets',
            'bundles' => [
                'yii\web\YiiAsset' => false,
                'yii\web\JqueryAsset' => false,
                'yii\bootstrap5\BootstrapAsset' => false,
                'yii\bootstrap5\BootstrapPluginAsset' => false,
                'backend\assets\AppAsset' => false,
                'yii\widgets\PjaxAsset' => false,
            ],
        ],

        /* =========================
         * MAILER
         * ========================= */
        'mailer' => [
            'class' => yii\symfonymailer\Mailer::class,
            'useFileTransport' => true,
        ],

        /* =========================
         * LOG (DISABLE FILE LOGGING)
         * ========================= */
        'log' => [
            'targets' => [],
        ],

        /* =========================
         * URL MANAGER
         * ========================= */
        'urlManager' => [
            'showScriptName' => true,
        ],
    ],
];