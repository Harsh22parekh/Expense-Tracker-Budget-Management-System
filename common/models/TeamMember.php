<?php
namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

class TeamMember extends ActiveRecord
{
    public $userName;
    public $userEmail;

    public static function tableName() { return '{{%team_member}}'; }

    public function behaviors() {
        return [ TimestampBehavior::class ];
    }

    public function rules() {
        return [
            [['team_id','userEmail'], 'required'],
            ['userEmail', 'email'],
            [['role'], 'string'],
            ['userEmail', 'validateUserEmail'],
            [['team_id', 'user_id'], 'unique', 'targetAttribute' => ['team_id', 'user_id'], 'message' => 'Member already exists in this team.'],
            [['team_id','user_id','created_at','updated_at'],'integer'],
            [['userEmail'], 'safe'],
        ];
    }

      public function validateUserEmail($attribute, $params)
    {
        $user = User::findOne(['email' => $this->$attribute, 'status' => 10]);
        if (!$user) {
            $this->addError($attribute, 'This email is not registered or inactive.');
            return;
        }
        if ($user->role !== 'member') {
            $this->addError($attribute, 'Only users with Member role can be added to team.');
            return;
        }
        $this->user_id = $user->id;
    }

    public function afterFind()
    {
        parent::afterFind();
        $this->userEmail = $this->user->email ?? null;
    }

    public function getTeam() {
        return $this->hasOne(Team::class, ['id'=>'team_id']);
    }

    public function getUser() {
        return $this->hasOne(User::class, ['id'=>'user_id']);
    }

    
}
