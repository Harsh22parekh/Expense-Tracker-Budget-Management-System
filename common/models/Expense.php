<?php

namespace common\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\web\UploadedFile;

class Expense extends ActiveRecord
{
    public $receiptFile;
    public $expense_type;
    public $new_category;

    public static function tableName()
    {
        return '{{%expense}}';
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
            [['user_id', 'amount', 'date', 'status'], 'required'],

            [['user_id', 'team_id', 'category_id'], 'integer'],

            ['amount', 'number', 'min' => 1],

            [['description'], 'string', 'max' => 255],

            [['new_category'], 'required', 'on' => 'web'],
            [['new_category'], 'string', 'max' => 100],

            [['date', 'team_id', 'expense_type'], 'safe'],

            ['status', 'in', 'range' => ['paid', 'unpaid']],

            [
                ['receiptFile'],
                'file',
                'extensions' => ['jpg', 'jpeg', 'png', 'pdf'],
                'maxFiles' => 5,
                'maxSize'  => 2 * 1024 * 1024,
                'skipOnEmpty' => true,
            ],
            
            ['receiptFile', 'validateReceiptCount'],
            ['receiptFile', 'validateTotalReceiptSize'],
            ['user_id', 'exist', 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
            ['category_id', 'exist', 'targetClass' => Category::class, 'targetAttribute' => ['category_id' => 'id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'Expense ID',
            'user_id' => 'User',
            'team_id' => 'Team',
            'category_id' => 'Category',
            'amount' => 'Amount',
            'description' => 'Description',
            'date' => 'Expense Date',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

public function validateTotalReceiptSize($attribute)
{
    if (empty($this->$attribute)) {
        return;
    }

    $totalSize = 0;
    foreach ($this->$attribute as $file) {
        $totalSize += $file->size;
    }

    if ($totalSize > (10 * 1024 * 1024)) {
        $this->addError(
            $attribute,
            'Total size of all receipts must not exceed 10 MB.'
        );
    }
}

public function validateReceiptCount($attribute)
{
    // new uploaded files
    $newFiles = $this->$attribute ?? [];
    $newCount = count($newFiles);

    // existing receipts from DB
    $existingCount = 0;
    if (!empty($this->receipt)) {
        $existing = json_decode($this->receipt, true);
        $existingCount = is_array($existing) ? count($existing) : 1;
    }

    if (($existingCount + $newCount) > 5) {
        $this->addError(
            $attribute,
            'You can upload maximum 5 receipts.'
        );
    }
}


    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getTeam()
    {
        return $this->hasOne(Team::class, ['id' => 'team_id']);
    }

    public function getCategory()
    {
        return $this->hasOne(Category::class, ['id' => 'category_id']);
    }
}
