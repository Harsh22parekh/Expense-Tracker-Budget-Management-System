<?php

namespace backend\controllers;

use Yii;
use yii\web\Controller;
use yii\web\UploadedFile;
use common\models\User;

class ProfileController extends Controller
{
    
    public function actionIndex()
    {
        /** @var \common\models\User $user */
        $user = Yii::$app->user->identity;

        if (!$user) {
            return $this->redirect(['/site/login']);
        }

        // File upload instance
        $oldImage = $user->profile_image;
        $user->scenario = 'updateProfile';

        if ($user->load(Yii::$app->request->post())) {

            $image = UploadedFile::getInstance($user, 'imageFile');

            if ($image) {
                $fileName = 'user_' . $user->id . '.' . $image->extension;
                $path = Yii::getAlias('@backend/web/uploads/users/' . $fileName);
                $image->saveAs($path);
                $user->profile_image = $fileName;
            } else {
                $user->profile_image = $oldImage;
            }

            if ($user->save(false)) {
                // Update customer information in Stripe if user has a Stripe customer ID
                try {
                    if (!empty($user->stripe_customer_id)) {
                        Yii::$app->stripe->updateCustomer($user);
                    }
                } catch (\Throwable $e) {
                    Yii::error(
                        'Stripe customer update failed for user ' . $user->id . ': ' . $e->getMessage(),
                        'stripe'
                    );
                }

                Yii::$app->session->setFlash('success', 'Profile updated successfully!');
                return $this->refresh();
            }
        }

        return $this->render('index', [
            'model' => $user
        ]);
    }
}
