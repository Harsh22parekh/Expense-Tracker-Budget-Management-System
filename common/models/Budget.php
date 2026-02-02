<?php

namespace common\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "budget".
 *
 * @property int $id
 * @property int $owner_id
 * @property int $category_id
 * @property string $period_type
 * @property string $start_date
 * @property string $end_date
 * @property float $amount
 * @property int $created_at
 * @property int $updated_at
 * @property User $owner
 * @property Category $category
 */
class Budget extends ActiveRecord
{ 
    public $new_category; 

    public static function tableName()
    {
        return '{{%budget}}';
    }

    public function behaviors()
    {
        return [
            TimestampBehavior::class,
        ];
    }

    /**
     * Validation rules
     */
   public function rules()
{
    return [

        [['owner_id', 'period_type', 'start_date', 'end_date', 'amount'], 'required'],

        ['category_id', 'required', 'when' => function ($model) {
            return empty($model->new_category);
        }, 'whenClient' => "function () {
            return $('#budget-new_category').val() === '';
        }"],

        ['new_category', 'required',
        'when' => function ($model) {
            return $model->isNewRecord && empty($model->category_id);
        },
        'whenClient' => "function () {
            return false; // update page pe kabhi required nahi
        }"
        ],

        ['category_id', 'required', 'on' => 'create'],
        [['owner_id', 'category_id', 'team_id'], 'integer'],
        [['start_date', 'end_date'], 'date', 'format' => 'php:Y-m-d'],
        ['amount', 'number', 'min' => 0],
        ['period_type', 'in', 'range' => ['monthly', 'quarterly', 'annual']],

        ['end_date', 'compare', 'compareAttribute' => 'start_date', 'operator' => '>='],

        [
            ['owner_id', 'category_id', 'period_type', 'start_date'],
            'unique',
            'targetAttribute' => ['owner_id', 'category_id', 'period_type', 'start_date'],
            'filter' => function ($query) {
                if (!$this->isNewRecord) {
                    $query->andWhere(['!=', 'id', $this->id]);
                }
            },
            'message' => 'Budget already exists for this category and period.'
        ],
    ];
}


    /**
     * Attribute labels
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'owner_id' => 'Owner',
            'category_id' => 'Category',
            'team_id' => 'Team',
            'period_type' => 'Period Type',
            'start_date' => 'Start Date',
            'end_date' => 'End Date',
            'amount' => 'Budget Amount',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /* =====================
     * Relations
     * ===================== */

    public function getOwner()
    {
        return $this->hasOne(User::class, ['id' => 'owner_id']);
    }

    public function getCategory()
    {
        return $this->hasOne(Category::class, ['id' => 'category_id']);
    }

    public function getTeam()
    {
        return $this->hasOne(\common\models\Team::class, ['id' => 'team_id']);
    }
    /* =====================
     * Helper Methods (future use)
     * ===================== */

    /**
     * Get total spent for this budget
     */
  public function getSpentAmount()
{
    $query = Expense::find()
        ->where(['category_id' => $this->category_id])
        ->andWhere(['between', 'date', $this->start_date, $this->end_date]);

    if (!empty($this->team_id)) {
        $query->andWhere(['team_id' => $this->team_id]);
    } else {
        $query->andWhere(['team_id' => null]);
    }

    return $query->sum('amount') ?? 0;
}

    /**
     * Get usage percentage
     */
    public function getUsagePercentage()
    {
        if ($this->amount == 0) {
            return 0;
        }

        return round(($this->getSpentAmount() / $this->amount) * 100, 2);
    }

    /**
     * Get variance (budget - spent)
     */
    public function getVariance()
    {
        return $this->amount - $this->getSpentAmount();
    }
}
