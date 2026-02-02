<?php

use yii\db\Migration;

class m251219_053100_add_owner_id_to_category extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
 $this->addColumn('{{%category}}', 'owner_id', $this->integer()->notNull()->after('id'));

        // index for performance
        $this->createIndex(
            'idx-category-owner_id',
            '{{%category}}',
            'owner_id'
        );

        // foreign key 
        $this->addForeignKey(
            'fk-category-owner_id',
            '{{%category}}',
            'owner_id',
            '{{%user}}',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-category-owner_id', '{{%category}}');
        $this->dropIndex('idx-category-owner_id', '{{%category}}');
        $this->dropColumn('{{%category}}', 'owner_id');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251219_053100_add_owner_id_to_category cannot be reverted.\n";

        return false;
    }
    */
}
