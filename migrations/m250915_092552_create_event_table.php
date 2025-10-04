<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%event}}`.
 */
class m250915_092552_create_event_table extends Migration
{
    /**
     * {@inheritdoc}
     */
     public function safeUp()
    {
        $this->createTable('{{%event}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string(150)->notNull(),
            'description' => $this->text(),
            'location' => $this->string(255)->notNull(),
            'start_time' => $this->dateTime()->notNull(),
            'end_time' => $this->dateTime()->notNull(),
            'price' => $this->decimal(10,2)->defaultValue(0.00),
            'total_seats' => $this->integer()->notNull(),
            'available_seats' => $this->integer()->notNull(),
            'created_by' => $this->integer()->notNull(), // admin id
            'status' => $this->smallInteger()->notNull()->defaultValue(1), // 1=active,0=cancelled
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        // foreign key: event.created_by -> admin.id
        $this->addForeignKey(
            'fk_event_admin',
            '{{%event}}',
            'created_by',
            '{{%admin}}',
            'id',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk_event_admin', '{{%event}}');
        $this->dropTable('{{%event}}');
    }
}
