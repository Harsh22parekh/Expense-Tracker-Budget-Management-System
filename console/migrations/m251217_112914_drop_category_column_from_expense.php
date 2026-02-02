<?php

use yii\db\Migration;

class m251217_112914_drop_category_column_from_expense extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropColumn('{{%expense}}', 'category');
    }

    public function safeDown()
    {
        $this->addColumn(
            '{{%expense}}',
            'category',
            $this->string(100)->notNull()->after('team_id')
        );
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m251217_112914_drop_category_column_from_expense cannot be reverted.\n";

        return false;
    }
    */
}
