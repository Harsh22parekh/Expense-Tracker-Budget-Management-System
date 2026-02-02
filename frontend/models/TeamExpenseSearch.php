<?php
namespace frontend\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Expense;

class TeamExpenseSearch extends Expense
{
    public $username;
    public $role;
    public $category_name; 

    public function rules()
    {
        return [
            [['category_name', 'status', 'date', 'username', 'role'], 'safe'],
        ];
    }

    public function search($params, $teamIds)
    {
        $query = Expense::find()
            ->alias('e')
            ->joinWith(['user u'])
            ->joinWith(['category c'])
            ->where(['e.team_id' => $teamIds]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 10],
            'sort' => [
                'defaultOrder' => ['date' => SORT_DESC],
                'attributes' => [
                    'date',
                    'amount',
                    'status',

                    // sort by category name
                    'category_name' => [
                        'asc'  => ['c.name' => SORT_ASC],
                        'desc' => ['c.name' => SORT_DESC],
                    ],

                    // sort by username
                    'username' => [
                        'asc'  => ['u.username' => SORT_ASC],
                        'desc' => ['u.username' => SORT_DESC],
                    ],
                ],
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        // filters
        $query->andFilterWhere(['like', 'c.name', $this->category_name])
              ->andFilterWhere(['e.status' => $this->status])
              ->andFilterWhere(['e.date' => $this->date])
              ->andFilterWhere(['like', 'u.username', $this->username])
              ->andFilterWhere(['u.role' => $this->role]);

        return $dataProvider;
    }
}
