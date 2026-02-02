<?php

namespace console\controllers;

use yii\console\Controller;
use common\models\User;
use yii\helpers\Security;

class SeedController extends Controller
{
    public function actionUsers($count = 10)
    {
        $faker = \Faker\Factory::create();

        echo "Seeding $count users...\n";

        for ($i = 0; $i < $count; $i++) {

            $user = new User();
            $user->username = $faker->userName;
            $user->email = $faker->email;
            $user->setPassword('pass_123');
            $user->generateAuthKey();
            $user->role = 'member';       
            $user->status = 10;

            if ($user->save()) {
                echo "User: {$user->username} Created\n";
            } else {
                print_r($user->errors);
            }
        }

        echo "Done!";
    }
}
