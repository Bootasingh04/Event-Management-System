<?php

use yii\db\Migration;

class m250926_124957_add_total_price_to_booking extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%booking}}', 'total_price', $this->decimal(10,2)->defaultValue(0.00)->after('seats_booked'));
    }

    public function safeDown()
    {
        $this->dropColumn('{{%booking}}', 'total_price');
    }
}