<?php

namespace frontend\models;

use Yii;
use yii\base\Model;
use common\models\User;

/**
 * Signup form
 */
class SignupForm extends Model
{
    public $username;
    public $email;
    public $password;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            ['username', 'trim'],
            ['username', 'required'],
            ['username', 'unique', 'targetClass' => '\common\models\User', 'message' => 'This username has already been taken.'],
            ['username', 'string', 'min' => 2, 'max' => 255],

            ['email', 'trim'],
            ['email', 'required'],
            ['email', 'email'],
            ['email', 'string', 'max' => 255],
            ['email', 'unique', 'targetClass' => '\common\models\User', 'message' => 'This email address has already been taken.'],

            ['password', 'required'],
            ['password', 'string', 'min' => 6],
        ];
    }

    /**
     * Signs user up.
     *
     * @return bool whether the creating new account was successful and email was sent
     */
public function signup()
{
    if (!$this->validate()) {
        return false;
    }

    $user = new User();
    $user->username = $this->username;
    $user->email    = $this->email;
    $user->setPassword($this->password);
    $user->generateAuthKey();
    $user->generateEmailVerificationToken();

    // IMPORTANT
    $user->status = User::STATUS_INACTIVE;
    $user->role   = User::ROLE_MEMBER;

    if ($user->save()) {

        // Create user (API call)
        try {
            if (empty($user->stripe_customer_id)) {
                $stripeCustomerId = Yii::$app->stripe->createCustomer($user);
                $user->stripe_customer_id = $stripeCustomerId;
                $user->save(false);
            }
        } catch (\Throwable $e) {
            Yii::error(
                'Stripe customer create failed for user ' . $user->id . ': ' . $e->getMessage(),
                'stripe'
            );
        }


        // Send verification email
        $this->sendEmail($user);

        return $user;
    }

    return false;
}



    /**
     * Sends confirmation email to user
     * @param User $user user model to with email should be send
     * @return bool whether the email was sent
     */
    protected function sendEmail($user)
    {
        return Yii::$app
            ->mailer
            ->compose(
                ['html' => 'emailVerify-html', 'text' => 'emailVerify-text'],
                ['user' => $user]
            )
            ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->name . ' robot'])
            ->setTo($this->email)
            ->setSubject('Account registration at ' . Yii::$app->name)
            ->send();
    }
}
