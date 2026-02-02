<?php

use yii\db\Migration;

class m251208_045026_add_role_to_team_member extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%team_member}}', 'role', $this->string(50)->defaultValue('member'));
    }

    public function safeDown()
    {
        $this->dropColumn('{{%team_member}}', 'role');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251208_045026_add_role_to_team_member cannot be reverted.\n";

        return false;
    }
    */
}
