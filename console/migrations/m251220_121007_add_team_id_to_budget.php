<?php

use yii\db\Migration;

class m251220_121007_add_team_id_to_budget extends Migration
{
    /**
     * {@inheritdoc}
     */
   public function safeUp()
    {
        $this->addColumn('{{%budget}}', 'team_id', $this->integer()->null()->after('budget_type'));

        $this->createIndex(
            'idx-budget-team_id',
            '{{%budget}}',
            'team_id'
        );

        $this->addForeignKey(
            'fk-budget-team_id',
            '{{%budget}}',
            'team_id',
            '{{%team}}',
            'id',
            'SET NULL',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-budget-team_id', '{{%budget}}');
        $this->dropIndex('idx-budget-team_id', '{{%budget}}');
        $this->dropColumn('{{%budget}}', 'team_id');
    }
    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251220_121007_add_team_id_to_budget cannot be reverted.\n";

        return false;
    }
    */
}
