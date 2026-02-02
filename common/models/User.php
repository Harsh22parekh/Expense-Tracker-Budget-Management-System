<?php

namespace common\models;

use Yii;
use yii\base\NotSupportedException;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;
use common\models\Company;
use yii\helpers\Url;

/**
 * User model
 *
 * @property integer $id
 * @property string $username
 * @property string $password_hash
 * @property string $password_reset_token
 * @property string $verification_token
 * @property string $email
 * @property string $auth_key
 * @property integer $status
 * @property integer $created_at
 * @property integer $updated_at
 * @property string $password write-only password
 */
class User extends ActiveRecord implements IdentityInterface
{

    public $password; 
    public $imageFile; 
    public $profile_image;

    const STATUS_DELETED = 0;
    const STATUS_INACTIVE = 9;
    const STATUS_ACTIVE = 10;

    const ROLE_OWNER = 'owner';
    const ROLE_ADMIN = 'admin';
    const ROLE_MEMBER = 'member';
      
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%user}}';
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::class,
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
{
    return [

        ['status', 'default', 'value' => self::STATUS_INACTIVE],
        ['status', 'in', 'range' => [self::STATUS_ACTIVE, self::STATUS_INACTIVE, self::STATUS_DELETED]],

        ['role', 'default', 'value' => self::ROLE_MEMBER],
        ['role', 'in', 'range' => [self::ROLE_OWNER,self::ROLE_ADMIN,self::ROLE_MEMBER]],

        [['username', 'email'], 'required'],
        ['username', 'string', 'min' => 5, 'max' => 50],
        ['username', 'match',
            'pattern' => '/^[a-zA-Z0-9._-]+$/',
            'message' => 'Only letters, numbers, dots, hyphens allowed.'
        ],

        [['stripe_customer_id'], 'string', 'max' => 100],
        
        ['email', 'email'],
        ['email', 'string', 'max' => 255],

        ['password', 'required', 'on' => 'create'],
        ['password', 'string', 'min' => 6],

        ['email', 'unique',
            'targetClass' => self::class,
            'message' => 'This email is already taken.'
        ],

        ['imageFile', 'file',
            'extensions' => ['png', 'jpg', 'jpeg'],
            'maxSize' => 2 * 1024 * 1024,
            'tooBig' => 'File must be smaller than 2MB.'
        ],

        [['profile_image'], 'safe'],
    ];
}


    public function scenarios()
{
    $scenarios = parent::scenarios();
    $scenarios['updateProfile'] = ['username', 'email', 'imageFile'];
    return $scenarios;
}

    /**
     * {@inheritdoc}
     */
    public static function findIdentity($id)
    {
        return static::findOne(['id' => $id, 'status' => self::STATUS_ACTIVE]);
    }

    /**
     * {@inheritdoc}
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        throw new NotSupportedException('"findIdentityByAccessToken" is not implemented.');
    }

    /**
     * Finds user by username
     *
     * @param string $username
     * @return static|null
     */
    public static function findByUsername($username)
    {
        return static::findOne(['username' => $username, 'status' => self::STATUS_ACTIVE]);
    }

    /**
     * Finds user by password reset token
     *
     * @param string $token password reset token
     * @return static|null
     */
    public static function findByPasswordResetToken($token)
    {
        if (!static::isPasswordResetTokenValid($token)) {
            return null;
        }

        return static::findOne([
            'password_reset_token' => $token,
            'status' => self::STATUS_ACTIVE,
        ]);
    }

    /**
     * Finds user by verification email token
     *
     * @param string $token verify email token
     * @return static|null
     */
    public static function findByVerificationToken($token) {
        return static::findOne([
            'verification_token' => $token,
            'status' => self::STATUS_INACTIVE
        ]);
    }

    /**
     * Finds out if password reset token is valid
     *
     * @param string $token password reset token
     * @return bool
     */
    public static function isPasswordResetTokenValid($token)
    {
        if (empty($token)) {
            return false;
        }

        $timestamp = (int) substr($token, strrpos($token, '_') + 1);
        $expire = Yii::$app->params['user.passwordResetTokenExpire'];
        return $timestamp + $expire >= time();
    }

    /**
     * {@inheritdoc}
     */
    public function getId()
    {
        return $this->getPrimaryKey();
    }

    /**
     * {@inheritdoc}
     */
    public function getAuthKey()
    {
        return $this->auth_key;
    }

    /**
     * {@inheritdoc}
     */
    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }

    /**
     * Validates password
     *
     * @param string $password password to validate
     * @return bool if password provided is valid for current user
     */
    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    /**
     * Generates password hash from password and sets it to the model
     *
     * @param string $password
     */
    public function setPassword($password)
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    /**
     * Generates "remember me" authentication key
     */
    public function generateAuthKey()
    {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }

    /**
     * Generates new password reset token
     */
    public function generatePasswordResetToken()
    {
        $this->password_reset_token = Yii::$app->security->generateRandomString() . '_' . time();
    }

    /**
     * Generates new token for email verification
     */
    public function generateEmailVerificationToken()
    {
        $this->verification_token = Yii::$app->security->generateRandomString() . '_' . time();
    }

    /**
     * Removes password reset token
     */
    public function removePasswordResetToken()
    {
        $this->password_reset_token = null;
    }

    public function uploadImage()
    {
        if ($this->imageFile) {

            $filename = 'user_' . time() . '.' . $this->imageFile->extension;

            $path = Yii::getAlias('@frontend/web/uploads/users/' . $filename);

            if ($this->imageFile->saveAs($path)) {
                return $filename;
            }
        }

        return false;
    }


    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {

            // Only hash password if provided
            if (!empty($this->password)) {
                $this->password_hash = Yii::$app->security->generatePasswordHash($this->password);
            }

            // image upload
            if ($this->imageFile instanceof \yii\web\UploadedFile) {
                $file = $this->uploadImage();
                if ($file) {
                    $this->profile_image = $file;
                }
            }
            
            // Auto-generate auth_key for new users
            if ($this->isNewRecord) {
                $this->auth_key = Yii::$app->security->generateRandomString();
            }

            return true;
        }
        return false;
    }

    public function isOwner() {
        return $this->role === self::ROLE_OWNER;
    }

    public function isMember() {
        return $this->role === self::ROLE_MEMBER;
    }

    public function hasCompany() {
        return Company::find()->where(['owner_id' => $this->id])->exists();
    }

    public function belongsToTeam() {
        return \common\models\TeamMember::find()->where(['user_id' => $this->id])->exists();
    }

    public function getAvatarUrl()
    {

        //  Uploaded image
        if ($this->profile_image && !str_starts_with($this->profile_image, 'dicebear:')) {
            return 'http://frontend.test/uploads/users/' . $this->profile_image;
        }

        //  DiceBear avatar
        if ($this->profile_image && str_starts_with($this->profile_image, 'dicebear:')) {

            $seed = str_replace('dicebear:', '', $this->profile_image);
            return 'https://api.dicebear.com/7.x/avataaars/svg?seed=' . urlencode($seed);
        }

        //  Fallback (first time user)
        return 'https://api.dicebear.com/7.x/avataaars/svg?seed=user-' . $this->id;
    }

}
