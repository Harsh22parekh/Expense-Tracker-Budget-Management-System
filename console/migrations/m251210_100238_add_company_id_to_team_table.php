<?php

use yii\db\Migration;

class m251210_100238_add_company_id_to_team_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
          $this->addColumn('{{%team}}', 'company_id', $this->integer()->after('id'));

    $this->addForeignKey(
        'fk-team-company',
        '{{%team}}',
        'company_id',
        '{{%company}}',
        'id',
        'CASCADE'
    );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
       $this->dropForeignKey('fk-team-company', '{{%team}}');
    $this->dropColumn('{{%team}}', 'company_id');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251210_100238_add_company_id_to_team_table cannot be reverted.\n";

        return false;
    }
    */
}
