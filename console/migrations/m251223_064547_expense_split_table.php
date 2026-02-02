<?php

use yii\db\Migration;

class m251223_064547_expense_split_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%expense_split}}', [
            'id' => $this->primaryKey(),
            'expense_id' => $this->integer()->notNull(),
            'user_id' => $this->integer()->notNull(),
            'amount' => $this->decimal(10,2)->notNull(),
            'created_at' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey(
            'fk_expense_split_expense',
            '{{%expense_split}}',
            'expense_id',
            '{{%expense}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk_expense_split_user',
            '{{%expense_split}}',
            'user_id',
            '{{%user}}',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        
        $this->dropForeignKey('fk_expense_split_user', '{{%expense_split}}');
        $this->dropForeignKey('fk_expense_split_expense', '{{%expense_split}}');

        $this->dropTable('{{%expense_split}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251223_064547_expense_split_table cannot be reverted.\n";

        return false;
    }
    */
}
