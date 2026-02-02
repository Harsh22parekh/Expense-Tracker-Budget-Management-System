<?php

use yii\db\Migration;

class m251201_065955_add_date_status_to_expense_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%expense}}', 'date', $this->date()->after('amount'));

        $this->addColumn('{{%expense}}', 'status', $this->string(20)->defaultValue('paid')->after('notes'));


    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
       $this->dropColumn('{{%expense}}', 'date');
        $this->dropColumn('{{%expense}}', 'status');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251201_065955_add_date_status_to_expense_table cannot be reverted.\n";

        return false;
    }
    */
}
