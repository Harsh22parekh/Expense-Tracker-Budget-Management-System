<?php

namespace frontend\models;

use yii\base\Model;
use common\models\UserSettings;

class SettingsForm extends Model
{
    public $currency;
    public $dark_mode;
    public $email_notifications;

    public function rules()
    {
        return [
            [['currency'], 'string'],
            [['dark_mode', 'email_notifications'], 'boolean'],
            [['currency', 'dark_mode', 'email_notifications'], 'safe'],
        ];
    }

    public function loadSettings(UserSettings $settings)
    {
        $this->currency = $settings->currency;
        $this->dark_mode = $settings->dark_mode;
        $this->email_notifications = $settings->email_notifications;
    }

    public function saveSettings(UserSettings $settings)
    {
        $settings->currency = $this->currency;
        $settings->dark_mode = $this->dark_mode;
        $settings->email_notifications = $this->email_notifications;

        return $settings->save(false);
    }
}
