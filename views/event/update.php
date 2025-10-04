<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Update Event';
?>

<h1><?= Html::encode($this->title) ?></h1>

<?php $form = ActiveForm::begin(); ?>

<?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
<?= $form->field($model, 'description')->textarea(['rows' => 4]) ?>
<?= $form->field($model, 'location')->textInput(['maxlength' => true]) ?>
<?= $form->field($model, 'start_time')->input('datetime-local', ['value' => date('Y-m-d\TH:i', strtotime($model->start_time))]) ?>
<?= $form->field($model, 'end_time')->input('datetime-local', ['value' => date('Y-m-d\TH:i', strtotime($model->end_time))]) ?>
<?= $form->field($model, 'total_seats')->input('number', ['min' => 1]) ?>
<?= $form->field($model, 'available_seats')->input('number', ['min' => 0, 'max' => $model->total_seats ?? 1000]) ?>
<?= $form->field($model, 'price')->input('number', ['step' => '0.01', 'min' => 0]) ?>
<?= $form->field($model, 'status')->dropDownList([1 => 'Active', 0 => 'Cancelled']) ?>

<div class="form-group">
    <?= Html::submitButton('Update', ['class' => 'btn btn-primary']) ?>
</div>

<?php ActiveForm::end(); ?>
