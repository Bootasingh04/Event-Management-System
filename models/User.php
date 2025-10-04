<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class User extends ActiveRecord implements IdentityInterface
{
    public $password; // virtual password field for signup/login

    public static function tableName()
    {
        return '{{%user}}';
    }

    public function rules()
    {
        return [
            [['username', 'email'], 'required', 'on' => 'create'], // required at signup
            ['email', 'required'], // always required
            ['email', 'email'],
            [['username', 'email'], 'unique'],
            [['phone'], 'string', 'max' => 15],
            [['password'], 'required', 'on' => 'create'],
            [['password'], 'string', 'min' => 6],
            [['created_at', 'updated_at'], 'integer'],
        ];
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if (!empty($this->password)) {
                $this->password_hash = Yii::$app->security->generatePasswordHash($this->password);
            }
            if ($this->isNewRecord) {
                $this->auth_key = Yii::$app->security->generateRandomString();
                $this->created_at = time();
            }
            $this->updated_at = time();
            return true;
        }
        return false;
    }

    // IdentityInterface methods
    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne(['auth_key' => $token]);
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return $this->auth_key;
    }

    public function validateAuthKey($authKey)
    {
        return $this->auth_key === $authKey;
    }

    // Find by username (keep for backward compatibility)
    public static function findByUsername($username)
    {
        return static::findOne(['username' => $username]);
    }

    // ✅ New method: Find by email
    public static function findByEmail($email)
    {
        return static::findOne(['email' => $email]);
    }

    // Validate password
    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }
}
