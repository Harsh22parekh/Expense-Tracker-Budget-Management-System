<?php

namespace common\models;

use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

class Category extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%category}}';
    }

    public function behaviors()
    {
        return [
            TimestampBehavior::class,
        ];
    }

    public function rules()
    {
        return [
            ['name', 'required'],
            [['owner_id'], 'integer'],
            ['name', 'string', 'max' => 100],
            ['name', 'unique', 'targetAttribute' => ['name', 'owner_id'],
            'message' => 'Category already exists']

        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'Category ID',
            'name' => 'Category Name',
            'owner_id' => 'Owner',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets the user who owns this category.
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOwner()
    {
        return $this->hasOne(User::class, ['id' => 'owner_id']);
    }

    /**
     * Gets the owner's username for display.
     *
     * @return string
     */
    public function getOwnerName()
    {
        return $this->owner ? $this->owner->username : 'N/A';
    }
}
