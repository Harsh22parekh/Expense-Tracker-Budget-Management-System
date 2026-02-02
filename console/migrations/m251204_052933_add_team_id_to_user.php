<?php

use yii\db\Migration;

class m251204_052933_add_team_id_to_user extends Migration
{
    /**
     * {@inheritdoc}
     */
   public function safeUp()
{
    // Add column
    $this->addColumn('{{%user}}', 'team_id', $this->integer()->null());

    // Create index for team_id (important for performance)
    $this->createIndex(
        'idx-user-team_id',
        '{{%user}}',
        'team_id'
    );

    // Add foreign key: user.team_id → team.id
    $this->addForeignKey(
        'fk-user-team_id',
        '{{%user}}',
        'team_id',
        '{{%team}}',
        'id',
        'SET NULL', 
        'CASCADE'  
    );
}

public function safeDown()
{
    // Drop foreign key
    $this->dropForeignKey(
        'fk-user-team_id',
        '{{%user}}'
    );

    // Drop index
    $this->dropIndex(
        'idx-user-team_id',
        '{{%user}}'
    );

    // Drop column
    $this->dropColumn('{{%user}}', 'team_id');
}


    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251204_052933_add_team_id_to_user cannot be reverted.\n";

        return false;
    }
    */
}
