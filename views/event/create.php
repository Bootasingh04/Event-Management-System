<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Create Event';
?>

<h1><?= Html::encode($this->title) ?></h1>

<?php $form = ActiveForm::begin(); ?>

<!-- Show validation errors if any -->
<?= $form->errorSummary($model, ['class' => 'alert alert-danger']) ?>

<?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
<?= $form->field($model, 'description')->textarea(['rows' => 4]) ?>
<?= $form->field($model, 'location')->textInput(['maxlength' => true]) ?>

<?= $form->field($model, 'start_time')->input('datetime-local', [
    'value' => $model->start_time ? date('Y-m-d\TH:i', strtotime($model->start_time)) : ''
]) ?>

<?= $form->field($model, 'end_time')->input('datetime-local', [
    'value' => $model->end_time ? date('Y-m-d\TH:i', strtotime($model->end_time)) : ''
]) ?>

<?= $form->field($model, 'total_seats')->input('number', ['min' => 1]) ?>
<?= $form->field($model, 'available_seats')->input('number', [
    'min' => 0,
    'max' => $model->total_seats ?? 1000
]) ?>

<?= $form->field($model, 'price')->input('number', ['step' => '0.01', 'min' => 0]) ?>

<!-- NEW: Event Type Dropdown -->
<?= $form->field($model, 'event_type')->dropDownList([
    'Conference' => 'Conference',
    'Workshop'   => 'Workshop',
    'Seminar'    => 'Seminar',
    'Concert'    => 'Concert',
    'Other'      => 'Other',
], ['prompt' => 'Select Event Type']) ?>

<?= $form->field($model, 'status')->dropDownList([1 => 'Active', 0 => 'Cancelled']) ?>

<div class="form-group">
    <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
</div>

<?php ActiveForm::end(); ?>
