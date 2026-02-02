<?php

namespace backend\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\Category;

/**
 * CategorySearch represents the model behind the search form of `common\models\Category`.
 */
class CategorySearch extends Category
{
    public $ownerName; 
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'owner_id'], 'integer'],
            [['name', 'created_at', 'updated_at',  'ownerName'], 'safe'],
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
     * {@inheritdoc}
     */
    public function attributes()
    {
        return array_merge(parent::attributes(), ['ownerName']);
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
    $query = Category::find();
    $query->joinWith(['owner']);

    $dataProvider = new ActiveDataProvider([
        'query' => $query,
        'pagination' => [
            'pageSize' => 10,
        ],
    ]);

    // sorting for owner name
    $dataProvider->sort->attributes['ownerName'] = [
        'asc' => ['user.username' => SORT_ASC],
        'desc' => ['user.username' => SORT_DESC],
    ];

    $this->load($params, $formName);

    if (!$this->validate()) {
        return $dataProvider;
    }

    // basic filters
    $query->andFilterWhere([
        'category.id' => $this->id,
        'category.owner_id' => $this->owner_id,
        'category.updated_at' => $this->updated_at,
    ]);

    // name & owner filter
    $query->andFilterWhere(['like', 'category.name', $this->name])
          ->andFilterWhere(['like', 'user.username', $this->ownerName]);

    if (!empty($this->created_at)) {
        $start = strtotime($this->created_at . ' 00:00:00');
        $end   = strtotime($this->created_at . ' 23:59:59');

        $query->andFilterWhere(['between', 'category.created_at', $start, $end]);
    }

    return $dataProvider;
}

}
