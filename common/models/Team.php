<?php 

namespace common\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use common\models\Company;

class Team extends ActiveRecord
{
    public $member_email;
    public $memberIds = [];

    public static function tableName()
    {
        return '{{%team}}';
    }

    public function behaviors()
    {
        return [
            TimestampBehavior::class,
        ];
    }

    public function rules()
    {
        return [
            [['name', 'owner_id'], 'required'],
            [['member_email'], 'email'],  
            [['owner_id', 'company_id'], 'integer'],
            [['name'], 'string', 'max' => 100],
            [['description'], 'string'],
            [['memberIds'], 'safe'],
        ];
    }

    public function getOwner()
    {
        return $this->hasOne(User::class, ['id' => 'owner_id']);
    }

    public function getMembers()
    {
        return $this->hasMany(TeamMember::class, ['team_id' => 'id']);
    }

    public function getCompany()
{
    return $this->hasOne(Company::class, ['id' => 'company_id']);
}

}
