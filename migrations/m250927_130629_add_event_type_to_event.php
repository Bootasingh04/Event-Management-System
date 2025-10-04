<?php

use yii\db\Migration;

class m250927_130629_add_event_type_to_event extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
{
    $this->addColumn('{{%event}}', 'event_type', $this->string(100)->notNull()->after('title'));
}

public function safeDown()
{
    $this->dropColumn('{{%event}}', 'event_type');
}

}
