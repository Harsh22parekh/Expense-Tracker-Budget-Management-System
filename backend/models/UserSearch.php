<?php

namespace backend\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\User;

/**
 * UserSearch represents the model behind the search form of `common\models\User`.
 */
class UserSearch extends User
{
    /**
     * {@inheritdoc}
     */
 public function rules()
{
    return [
        [['id', 'status'], 'integer'],
        [['username', 'email', 'role', 'profile_image', 'created_at', 'updated_at'], 'safe'],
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
    $query = User::find();

    $pageSize = $params['per-page'] ?? 10;

    $dataProvider = new ActiveDataProvider([
        'query' => $query,
        'sort' => [
            'defaultOrder' => ['id' => SORT_DESC],
        ],
        'pagination' => [
            'pageSize' => $pageSize,
        ],
    ]);
 
    $this->load($params, $formName);

    if (!$this->validate()) {
        return $dataProvider;
    }

    // BASIC FILTERS
    $query->andFilterWhere([
        'id' => $this->id,
        'status' => $this->status,
    ]);

    $query->andFilterWhere(['like', 'username', $this->username])
          ->andFilterWhere(['like', 'email', $this->email])
          ->andFilterWhere(['role' => $this->role]);

    // CREATED DATE FILTER
    if (!empty($this->created_at)) {
        $start = strtotime($this->created_at . ' 00:00:00');
        $end   = strtotime($this->created_at . ' 23:59:59');

        $query->andFilterWhere(['between', 'created_at', $start, $end]);
    }

    // UPDATED DATE FILTER
    if (!empty($this->updated_at)) {
        $start = strtotime($this->updated_at . ' 00:00:00');
        $end   = strtotime($this->updated_at . ' 23:59:59');

        $query->andFilterWhere(['between', 'updated_at', $start, $end]);
    }

    return $dataProvider;
}

}
