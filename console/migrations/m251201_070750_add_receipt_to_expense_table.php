<?php

use yii\db\Migration;

class m251201_070750_add_receipt_to_expense_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%expense}}', 'receipt', $this->string(255)->null()->after('status'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%expense}}', 'receipt');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251201_070750_add_receipt_to_expense_table cannot be reverted.\n";

        return false;
    }
    */
}
