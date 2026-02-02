<?php

namespace common\models;

use yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Budget;

class BudgetSearch1 extends Budget
{
    /* EXTRA FILTER FIELDS */
    public $category_name;
    public $owner_name;
    public $budget_type; 

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'owner_id', 'category_id', 'team_id'], 'integer'],
            [['period_type', 'start_date', 'end_date'], 'safe'],
            [['amount'], 'number'],

            // virtual
            [['category_name', 'budget_type', 'owner_name'], 'safe'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    /**
     * Admin search
     */
    public function search($params, $formName = null)
    {
        $query = Budget::find()
            ->alias('b')
            ->joinWith(['category c', 'owner o', 'team t']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 5,
            ],
            'sort' => [
                'defaultOrder' => ['id' => SORT_DESC],
            ],
        ]);

        $this->load($params, $formName);

        if (!$this->validate()) {
            return $dataProvider;
        }

        /* BASIC FILTERS */
        $query->andFilterWhere([
            'b.id'         => $this->id,
            'b.owner_id'   => $this->owner_id,
            'b.category_id'=> $this->category_id,
            'b.amount'     => $this->amount,
        ]);

        /* PERIOD */
        $query->andFilterWhere(['b.period_type' => $this->period_type]);

        /* CATEGORY NAME */
        $query->andFilterWhere(['like', 'c.name', $this->category_name]);

        $query->andFilterWhere(['like', 'o.username', $this->owner_name]);
        
        /* DATE RANGE */
        if (!empty($this->start_date)) {
            $query->andWhere(['>=', 'b.start_date', $this->start_date]);
        }

        if (!empty($this->end_date)) {
            $query->andWhere(['<=', 'b.end_date', $this->end_date]);
        }

        /* BUDGET TYPE (Personal / Team) */
        if ($this->budget_type === 'personal') {
            $query->andWhere(['b.team_id' => null]);
        }

        if ($this->budget_type === 'team') {
            $query->andWhere(['IS NOT', 'b.team_id', null]);
        }

        return $dataProvider;
    }
}
