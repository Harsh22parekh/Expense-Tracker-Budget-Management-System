<?php

namespace common\components;

use Yii;
use Stripe\StripeClient;

class StripeService
{
    private StripeClient $stripe;

    public function __construct()
    {
        $this->stripe = new StripeClient(
            Yii::$app->params['stripe']['secretKey']
        );
    }

    // Users API
    public function createCustomer($user): string
    {
        $customer = $this->stripe->customers->create([
            'email' => $user->email,
            'name'  => $user->username,
            'description' => 'Expense Manager User',
            'metadata' => [
                'user_id' => $user->id,
                'role'    => $user->role,
            ],
        ]);

        return $customer->id;
    }

    public function updateCustomer($user)
    {
        if (empty($user->stripe_customer_id)) {
            throw new \Exception('User does not have a Stripe customer ID');
        }

        $this->stripe->customers->update($user->stripe_customer_id, [
            'email' => $user->email,
            'name'  => $user->username,
            'description' => 'Expense Manager User',
            'metadata' => [
                'user_id' => $user->id,
                'role'    => $user->role,
            ],
        ]);
    }

}
