<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%budget}}`.
 */
class m251217_105400_create_budget_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%budget}}', [
            'id' => $this->primaryKey(),

            // owner who manages budget
            'owner_id' => $this->integer()->notNull(),

            // category of budget
            'category_id' => $this->integer()->notNull(),

            // monthly / quarterly / annual
            'period_type' => $this->string(20)->notNull(),

            // budget duration
            'start_date' => $this->date()->notNull(),
            'end_date'   => $this->date()->notNull(),

            // budget amount
            'amount' => $this->decimal(10,2)->notNull(),

            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        // indexes
        $this->createIndex('idx-budget-owner', '{{%budget}}', 'owner_id');
        $this->createIndex('idx-budget-category', '{{%budget}}', 'category_id');

        // unique budget per category + period + date range
        $this->createIndex(
            'uniq-budget-owner-category-period',
            '{{%budget}}',
            ['owner_id', 'category_id', 'period_type', 'start_date'],
            true
        );

        // foreign keys
        $this->addForeignKey(
            'fk-budget-owner',
            '{{%budget}}',
            'owner_id',
            '{{%user}}',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-budget-category',
            '{{%budget}}',
            'category_id',
            '{{%category}}',
            'id',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-budget-owner', '{{%budget}}');
        $this->dropForeignKey('fk-budget-category', '{{%budget}}');

        $this->dropTable('{{%budget}}');
    }

}
