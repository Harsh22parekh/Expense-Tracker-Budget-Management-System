<?php
return [
    'adminEmail' => 'admin@example.com',
    'supportEmail' => 'support@example.com',
    'senderEmail' => 'noreply@example.com',
    'senderName' => 'Example.com mailer',
    'user.passwordResetTokenExpire' => 3600,
    'user.passwordMinLength' => 8,
    'emailVerificationTokenExpire' => 24*3600,

    'stripe' => [
        'publishableKey' => getenv('STRIPE_PUBLISHABLE_KEY'),
        'secretKey'      => getenv('STRIPE_SECRET_KEY'),
    ],
];
