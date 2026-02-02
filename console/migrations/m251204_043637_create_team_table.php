<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%team}}`.
 */
class m251204_043637_create_team_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%team}}', [
            'id' => $this->primaryKey(),
            'owner_id' => $this->integer()->notNull(),
            'name' => $this->string(255)->notNull(),
            'description' => $this->text()->null(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

            $this->addForeignKey('fk-team-owner', '{{%team}}', 'owner_id', '{{%user}}', 'id', 'CASCADE');

             $this->createTable('{{%team_member}}', [
            'id' => $this->primaryKey(),
            'team_id' => $this->integer()->notNull(),
            'user_id' => $this->integer()->notNull(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey('fk-team_member-team', '{{%team_member}}', 'team_id', '{{%team}}', 'id', 'CASCADE');
        $this->addForeignKey('fk-team_member-user', '{{%team_member}}', 'user_id', '{{%user}}', 'id', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-team_member-user', '{{%team_member}}');
        $this->dropForeignKey('fk-team_member-team', '{{%team_member}}');
        $this->dropTable('{{%team_member}}');

        $this->dropForeignKey('fk-team-owner', '{{%team}}');
        $this->dropTable('{{%team}}');
    }
}
