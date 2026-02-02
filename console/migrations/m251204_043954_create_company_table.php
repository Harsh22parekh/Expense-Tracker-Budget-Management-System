<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%company}}`.
 */
class m251204_043954_create_company_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
       $this->createTable('{{%company}}', [
            'id' => $this->primaryKey(),
            'owner_id' => $this->integer()->notNull(),
            'name' => $this->string(255)->notNull(),
            'address' => $this->text()->null(),
            'phone' => $this->string(50)->null(),
            'gst' => $this->string(100)->null(),
            'logo' => $this->string(255)->null(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey('fk-company-owner', '{{%company}}', 'owner_id', '{{%user}}', 'id', 'CASCADE');
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-company-owner', '{{%company}}');
        $this->dropTable('{{%company}}');
    }
}
