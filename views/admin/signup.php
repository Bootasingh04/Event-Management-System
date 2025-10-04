<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Admin Signup';
?>

<h1><?= Html::encode($this->title) ?></h1>

<?php $form = ActiveForm::begin(); ?>

<?= $form->field($model, 'username') ?>
<?= $form->field($model, 'email') ?>
<?= $form->field($model, 'phone') ?>
<?= $form->field($model, 'password')->passwordInput() ?>

<div class="form-group">
    <?= Html::submitButton('Signup', ['class' => 'btn btn-success']) ?>
</div>

<?php ActiveForm::end(); ?>
