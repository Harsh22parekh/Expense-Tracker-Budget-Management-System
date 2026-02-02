<?php
namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use frontend\models\ProfileForm;
use common\models\User;
use yii\helpers\Url;
use yii\web\UploadedFile;

class ProfileController extends Controller
{
    public function actionIndex()
{
    /** @var \common\models\User $user */
    $user = Yii::$app->user->identity;
    $model = new ProfileForm();

    if (Yii::$app->request->isPost) {

        $post = Yii::$app->request->post();


        // UPDATE USERNAME ALWAYS 
        if (isset($post['User']['username'])) {
            $user->username = trim($post['User']['username']);
        }

        // HANDLE PROFILE IMAGE UPLOAD 
     $model->profile_image = UploadedFile::getInstance($model, 'profile_image');

if ($model->profile_image) {

    $fileName = time() . '_' . uniqid() . '.' . $model->profile_image->extension;
    $uploadDir = Yii::getAlias('@frontend/web/uploads/users/');

    // create folder if not exists
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0775, true);
    }

    $uploadPath = $uploadDir . $fileName;

    if ($model->profile_image->saveAs($uploadPath)) {

        // delete old image
        if (!empty($user->profile_image)) {
            $oldPath = $uploadDir . $user->profile_image;
            if (file_exists($oldPath)) {
                @unlink($oldPath);
            }
        }

        $user->profile_image = $fileName;
    }

}



        // HANDLE EMAIL CHANGE 
        $newEmail = isset($post['User']['email']) ? trim($post['User']['email']) : $user->email;

        // IF EMAIL IS SAME → SAVE USERNAME + IMAGE ONLY
        if ($newEmail === $user->email) {

            $user->save(false);

            $user = User::findOne($user->id);
            Yii::$app->user->setIdentity($user);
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

            Yii::$app->session->setFlash('success', 'Profile updated successfully.');
            return $this->refresh();
        }

        $exists = User::find()
            ->where(['email' => $newEmail])
            ->andWhere(['<>', 'id', $user->id])
            ->exists();

        if ($exists) {
            Yii::$app->session->setFlash('error', 'This email is already used by another account.');
            return $this->refresh();
        }

        // SEND VERIFICATION FOR NEW EMAIL 
        $user->generateEmailVerificationToken();
        $user->save(false);

        $verifyUrl = Url::to([
            '/profile/verify-new-email',
            'token' => $user->verification_token,
            'email' => $newEmail
        ], true);

        Yii::$app->mailer->compose()
            ->setTo($newEmail)
            ->setFrom([Yii::$app->params['adminEmail'] ?? 'noreply@expensepro.com' => 'ExpensePro'])
            ->setSubject('Please verify your new email address')
            ->setHtmlBody("
                <p>Hello {$user->username},</p>
                <p>Please verify your new email by clicking the link below:</p>
                <p><a href='{$verifyUrl}'>{$verifyUrl}</a></p>
                <p>If you did not request this, please ignore this message.</p>
            ")
            ->send();

        Yii::$app->session->setFlash('info', 
            'A verification link has been sent to your new email address. Please check Mailtrap.'
        );

        return $this->refresh();
    }

    return $this->render('index', [
        'model' => $model,
        'user' => $user
    ]);
}


    public function actionVerifyNewEmail($token, $email)
    {
        $user = User::findOne(['verification_token' => $token]);

        if (!$user) {
            throw new NotFoundHttpException('Invalid or expired token.');
        }

        // Optional: check token expiry if you added expiry logic (timestamp in token)
        // Example if token contains time: explode('_') and check
        if (strpos($token, '_') !== false) {
            $parts = explode('_', $token);
            $time = (int) end($parts);
            $expireSeconds = Yii::$app->params['emailVerificationTokenExpire'] ?? 24*3600;
            if ($time + $expireSeconds < time()) {
                Yii::$app->session->setFlash('error','Token expired. Please request another email change.');
                return $this->redirect(['index']);
            }
        }

        // Update email now (final step)
        $user->email = $email;
        $user->verification_token = null;
        $user->save(false);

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

        Yii::$app->session->setFlash('success', 'Your email address has been updated.');
        return $this->redirect(['index']);
    }

    public function actionDeleteImage()
{
     /** @var \common\models\User $user */
    $user = Yii::$app->user->identity;

    if (!$user) {
        throw new NotFoundHttpException("User not found");
    }

    // If no image exists → redirect
    if (!$user->profile_image) {
        Yii::$app->session->setFlash('error', 'No profile picture to delete.');
        return $this->redirect(['index']);
    }

    // File path
    $filePath = Yii::getAlias('@frontend/web/uploads/users/' . $user->profile_image);

    // Delete file from server
    if (file_exists($filePath)) {
        @unlink($filePath);
    }

    // Remove from DB
    $user->profile_image = null;
    $user->save(false);

    Yii::$app->session->setFlash('success', 'Profile picture deleted.');
    return $this->redirect(['index']);
}

}
