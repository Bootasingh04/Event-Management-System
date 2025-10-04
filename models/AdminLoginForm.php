<?php
namespace app\models;

use Yii;
use yii\base\Model;

class AdminLoginForm extends Model
{
    public $email;
    public $password;
    public $rememberMe = true;

    private $_admin = false;

    public function rules()
    {
        return [
            [['email', 'password'], 'required'],
            ['email', 'email'],
            ['rememberMe', 'boolean'],
            ['password', 'validatePassword'],
        ];
    }

    public function validatePassword($attribute, $params)
    {
        if ($this->hasErrors()) {
            return;
        }
        $admin = $this->getAdmin();
        if (!$admin || !$admin->validatePassword($this->password)) {
            $this->addError($attribute, 'Incorrect email or password.');
        }
    }

    public function login()
    {
        if ($this->validate()) {
            return Yii::$app->admin->login($this->getAdmin(), $this->rememberMe ? 3600*24*30 : 0);
        }
        return false;
    }

    protected function getAdmin()
    {
        if ($this->_admin === false) {
            $this->_admin = Admin::findByEmail($this->email);
        }
        return $this->_admin;
    }
}
