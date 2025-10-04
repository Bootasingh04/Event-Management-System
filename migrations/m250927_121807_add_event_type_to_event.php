<?php

use yii\db\Migration;

class m250927_121807_add_event_type_to_event extends Migration
{
    /**
     * {@inheritdoc}
     */
   public function safeUp()
{
    $this->addColumn('{{%event}}', 'event_type', $this->string()->notNull()->after('title'));
}

public function safeDown()
{
    $this->dropColumn('{{%event}}', 'event_type');
}

}
