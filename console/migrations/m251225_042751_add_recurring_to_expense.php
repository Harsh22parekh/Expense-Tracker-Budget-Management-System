<?php

use yii\db\Migration;

class m251225_042751_add_recurring_to_expense extends Migration
{
    /**
     * {@inheritdoc}
     */
      public function safeUp()
    {
        $this->addColumn('{{%expense}}', 'is_recurring', $this->boolean()->defaultValue(0));
        $this->addColumn('{{%expense}}', 'recurring_type', "ENUM('daily','monthly','yearly') NULL");
    }

    public function safeDown()
    {
        $this->dropColumn('{{%expense}}', 'recurring_type');
        $this->dropColumn('{{%expense}}', 'is_recurring');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251225_042751_add_recurring_to_expense cannot be reverted.\n";

        return false;
    }
    */
}
