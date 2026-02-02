<?php

namespace common\models;

use yii\db\ActiveRecord;

class Notification extends ActiveRecord
{
    public static function tableName()
    {
        return 'notification';
    }

    public function rules()
    {
        return [
            [['user_id', 'message'], 'required'],
            [['user_id', 'created_at'], 'integer'],
            [['message'], 'string'],
            [['status'], 'in', 'range' => ['pending', 'sent']],
            [['title'], 'string', 'max' => 255],
        ];
    }
}
