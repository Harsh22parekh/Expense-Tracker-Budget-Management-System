<?php

use yii\db\Migration;

class m251209_065745_add_team_id_to_expense extends Migration
{
    /**
     * {@inheritdoc}
     */
   public function safeUp()
    {
        // team_id column add
        $this->addColumn('{{%expense}}', 'team_id', $this->integer()->after('user_id'));

        // FK relation add
        $this->addForeignKey(
            'fk-expense-team_id',
            '{{%expense}}',
            'team_id',
            '{{%team}}',
            'id',
            'SET NULL',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        // pehle FK hatao
        $this->dropForeignKey('fk-expense-team_id', '{{%expense}}');

        // column delete
        $this->dropColumn('{{%expense}}', 'team_id');
    }


    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251209_065745_add_team_id_to_expense cannot be reverted.\n";

        return false;
    }
    */
}
