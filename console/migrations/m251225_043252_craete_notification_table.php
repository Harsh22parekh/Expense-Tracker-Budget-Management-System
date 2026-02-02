<?php

use yii\db\Migration;

class m251225_043252_craete_notification_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%notification}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'title' => $this->string(255),
            'message' => $this->text(),
            'status' => $this->string(20)->defaultValue('pending'),
            'created_at' => $this->integer(),
        ]);

        $this->addForeignKey(
            'fk_notification_user',
            '{{%notification}}',
            'user_id',
            '{{%user}}',
            'id',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropTable('{{%notification}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251225_043252_craete_notification_table cannot be reverted.\n";

        return false;
    }
    */
}
