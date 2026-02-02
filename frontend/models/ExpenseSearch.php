<?php
namespace frontend\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Expense;

class ExpenseSearch extends Expense
{
    // virtual attribute for category name search
    public $category_name;

    public function rules()
    {
        return [
            [['category_name', 'status'], 'safe'],
            [['amount'], 'number'],
            [['date'], 'safe'],
        ];
    }

  public function search($params)
{
    $user = \Yii::$app->user->identity;

    $query = Expense::find()
        ->alias('e')
        ->joinWith(['category c'])
        ->where(['e.user_id' => $user->id]);

    // OWNER → sirf personal expenses
    if ($user->role === 'owner') {
        $query->andWhere(['e.team_id' => null]);
    }
    // MEMBER → koi extra filter nahi (personal + team dono)

    $dataProvider = new ActiveDataProvider([
        'query' => $query,
        'pagination' => ['pageSize' => 10],
        'sort' => [
            'defaultOrder' => ['date' => SORT_DESC],
            'attributes' => [
                'date',
                'amount',
                'status',
                'category_name' => [
                    'asc'  => ['c.name' => SORT_ASC],
                    'desc' => ['c.name' => SORT_DESC],
                ],
            ],
        ],
    ]);

    $this->load($params);

    if (!$this->validate()) {
        return $dataProvider;
    }

    $query->andFilterWhere(['like', 'c.name', $this->category_name])
          ->andFilterWhere(['e.status' => $this->status])
          ->andFilterWhere(['e.amount' => $this->amount])
          ->andFilterWhere(['e.date' => $this->date]);

    return $dataProvider;
}
}
