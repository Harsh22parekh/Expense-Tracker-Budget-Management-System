<?php

namespace common\models;

use yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Budget;

/**
 * BudgetSearch represents the model behind the search form of `common\models\Budget`.
 */
class BudgetSearch extends Budget
{
    public $category_name; 
    public $start_from;
    public $end_to;
    public $budget_type;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'owner_id', 'category_id', 'created_at', 'updated_at'], 'integer'],
            [['period_type', 'start_date', 'end_date'], 'safe'],
            [['amount'], 'number'],
            [['category_name', 'budget_type'], 'safe'], 
            [['start_from', 'end_to'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     * @param string|null $formName Form name to be used into `->load()` method.
     *
     * @return ActiveDataProvider
     */
   public function search($params, $formName = null)
{
$query = Budget::find()
    ->alias('b')
    ->joinWith(['category c'])
    ->where(['b.owner_id' => Yii::$app->user->id]);


    $dataProvider = new ActiveDataProvider([
        'query' => $query,
        'pagination' => [
                'pageSize' => 10,
            ],
    ]);

    $this->load($params, $formName);

    if (!$this->validate()) {
        return $dataProvider;
    }

    // exact filters
    $query->andFilterWhere([
        'b.id' => $this->id,
        'b.owner_id' => $this->owner_id,
        'b.category_id' => $this->category_id,
        'b.amount' => $this->amount,
    ]);

    // text filters
    $query->andFilterWhere(['like', 'b.period_type', $this->period_type]);
    $query->andFilterWhere(['like', 'c.name', $this->category_name]);

    if ($this->budget_type === 'personal') {
    $query->andWhere(['b.team_id' => null]);
}

if ($this->budget_type === 'team') {
    $query->andWhere(['IS NOT', 'b.team_id', null]);
}

    // date range filters
    if (!empty($this->start_from)) {
        $query->andWhere(['>=', 'b.start_date', $this->start_from]);
    }

    if (!empty($this->end_to)) {
        $query->andWhere(['<=', 'b.end_date', $this->end_to]);
    }

    return $dataProvider;
}

}
