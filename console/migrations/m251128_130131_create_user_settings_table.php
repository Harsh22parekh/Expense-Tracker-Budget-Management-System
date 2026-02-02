<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%user_settings}}`.
 */
class m251128_130131_create_user_settings_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%user_settings}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull()->unique(),

            // Settings fields
            'currency' => $this->string(10)->defaultValue('INR'),
            'dark_mode' => $this->tinyInteger()->defaultValue(0),
            'email_notifications' => $this->tinyInteger()->defaultValue(1),

            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);

        // FK constraint
        $this->addForeignKey(
            'fk_user_settings_user',
            '{{%user_settings}}',
            'user_id',
            '{{%user}}',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk_user_settings_user', '{{%user_settings}}');
        $this->dropTable('{{%user_settings}}');
    }
}
