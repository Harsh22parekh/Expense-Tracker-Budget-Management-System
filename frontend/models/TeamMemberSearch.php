<?php

namespace frontend\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\TeamMember;

/**
 * TeamMemberSearch represents the model behind the search form of `common\models\TeamMember`.
 */
class TeamMemberSearch extends TeamMember
{
    public $userName;
    public $userEmail;
    public $role; 
    public $teamName;
    public $owner_id;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'team_id', 'user_id', 'created_at', 'updated_at'], 'integer'],
           [['userName', 'userEmail', 'role'], 'safe'],
           [['teamName'], 'safe'],
            [['owner_id'], 'safe'],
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
       $query = TeamMember::find()
        ->joinWith(['user', 'team'])
        ->where(['team.owner_id' => Yii::$app->user->id]); 

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params, $formName);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        if (!empty($this->owner_id)) {
            $query->andWhere(['team.owner_id' => $this->owner_id]);
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'team_id' => $this->team_id,
            'user_id' => $this->user_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'user.username', $this->userName]);
        $query->andFilterWhere(['like', 'user.email', $this->userEmail]);
        $query->andFilterWhere(['like', 'team.name', $this->teamName]);
        $query->andFilterWhere(['team_member.role' => $this->role]);

        return $dataProvider;
    }
}
