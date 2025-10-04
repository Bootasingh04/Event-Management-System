<?php

use yii\db\Migration;

class m250919_061607_seed_admin extends Migration
{
    /**
     * {@inheritdoc}
     */
   public function safeUp()
    {
        $security = Yii::$app->security;

        $this->insert('{{%admin}}', [
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password_hash' => $security->generatePasswordHash('admin123'),
            'auth_key' => $security->generateRandomString(),
            'phone' => '0000000000',
            'created_at' => time(),
            'updated_at' => time(),
        ]);
    }

    public function safeDown()
    {
        $this->delete('{{%admin}}', ['username' => 'admin']);
    }
}
