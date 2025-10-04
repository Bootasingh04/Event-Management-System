<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%booking}}`.
 */
class m250915_093516_create_booking_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%booking}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'event_id' => $this->integer()->notNull(),
            'seats_booked' => $this->integer()->notNull()->defaultValue(1),
            'booking_date' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
            'status' => $this->string(20)->notNull()->defaultValue('confirmed'), 
            // confirmed, cancelled, pending etc.
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        // Add foreign keys
        $this->addForeignKey(
            'fk_booking_user',
            '{{%booking}}',
            'user_id',
            '{{%user}}',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk_booking_event',
            '{{%booking}}',
            'event_id',
            '{{%event}}',
            'id',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk_booking_user', '{{%booking}}');
        $this->dropForeignKey('fk_booking_event', '{{%booking}}');
        $this->dropTable('{{%booking}}');
    }
}
