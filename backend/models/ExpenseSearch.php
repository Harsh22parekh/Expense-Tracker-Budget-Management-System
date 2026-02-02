<?php

namespace backend\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Expense;

class ExpenseSearch extends Expense
{
    public $type;          // personal | team
    public $username;      // user.username
    public $role;          // user.role
    public $category_name; // category.name

    public function rules()
    {
        return [
            [['id', 'user_id', 'team_id'], 'integer'],
            [['category_name', 'status', 'date', 'type', 'username', 'role'], 'safe'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = Expense::find()
            ->alias('e')
            ->joinWith([
                'user u',
                'category c'
            ]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 10,
            ],
            'sort' => [
                'defaultOrder' => ['created_at' => SORT_DESC],
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'e.id'       => $this->id,
            'e.user_id'  => $this->user_id,
            'e.team_id'  => $this->team_id,
            'e.status'   => $this->status,
            'e.date'     => $this->date,
        ]);

        // USER FILTERS
         
        $query->andFilterWhere(['like', 'u.username', $this->username])
              ->andFilterWhere(['u.role' => $this->role]);

        
        // CATEGORY FILTER
         
        $query->andFilterWhere(['like', 'c.name', $this->category_name]);

        // PERSONAL / TEAM FILTER
         
        if ($this->type === 'personal') {
            $query->andWhere(['e.team_id' => null]);
        } elseif ($this->type === 'team') {
            $query->andWhere(['IS NOT', 'e.team_id', null]);
        }

        return $dataProvider;
    }
}
