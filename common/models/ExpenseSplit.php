<?php

namespace common\models;

use yii\db\ActiveRecord;

class ExpenseSplit extends ActiveRecord
{
    public static function tableName()
    {
        return 'expense_split';
    }

    public function rules()
    {
        return [
            [['expense_id', 'user_id', 'amount'], 'required'],
            [['expense_id', 'user_id'], 'integer'],
            ['amount', 'number', 'min' => 0.01],
        ];
    }

    public function getExpense()
    {
        return $this->hasOne(Expense::class, ['id' => 'expense_id']);
    }
}
