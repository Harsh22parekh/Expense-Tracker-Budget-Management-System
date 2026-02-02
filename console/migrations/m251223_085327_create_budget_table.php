<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%budget}}`.
 */
class m251223_085327_create_budget_table extends Migration
{
    /**
     * {@inheritdoc}
     */
   public function safeUp()
    {
        $this->createTable('{{%budget}}', [
            'id' => $this->primaryKey(),

            'owner_id'    => $this->integer()->notNull(),
            'category_id' => $this->integer()->notNull(),

            // NULL = Personal Budget
            // NOT NULL = Team Budget
            'team_id'     => $this->integer()->null(),

            'period_type' => $this->string(20)->notNull(), // monthly, quarterly, annual
            'start_date'  => $this->date()->notNull(),
            'end_date'    => $this->date()->notNull(),

            'amount'      => $this->decimal(10, 2)->notNull(),

            'created_at'  => $this->integer()->notNull(),
            'updated_at'  => $this->integer()->notNull(),
        ]);

        /* =========================
         * INDEXES
         * ========================= */

        $this->createIndex(
            'idx-budget-owner_id',
            '{{%budget}}',
            'owner_id'
        );

        $this->createIndex(
            'idx-budget-category_id',
            '{{%budget}}',
            'category_id'
        );

        $this->createIndex(
            'idx-budget-team_id',
            '{{%budget}}',
            'team_id'
        );

        // Prevent duplicate budgets for same period
        $this->createIndex(
            'uniq-budget-owner-category-period-start-team',
            '{{%budget}}',
            ['owner_id', 'category_id', 'period_type', 'start_date', 'team_id'],
            true
        );

        /* =========================
         * FOREIGN KEYS
         * ========================= */

        $this->addForeignKey(
            'fk-budget-owner_id',
            '{{%budget}}',
            'owner_id',
            '{{%user}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-budget-category_id',
            '{{%budget}}',
            'category_id',
            '{{%category}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-budget-team_id',
            '{{%budget}}',
            'team_id',
            '{{%team}}',
            'id',
            'SET NULL',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-budget-team_id', '{{%budget}}');
        $this->dropForeignKey('fk-budget-category_id', '{{%budget}}');
        $this->dropForeignKey('fk-budget-owner_id', '{{%budget}}');

        $this->dropTable('{{%budget}}');
    }
}
