<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Event $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="event-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <!-- ✅ Event Type Dropdown -->
    <?= $form->field($model, 'event_type')->dropDownList([
        'Music' => 'Music',
        'Sports' => 'Sports',
        'Tech' => 'Tech',
        'Workshop' => 'Workshop',
        'Other' => 'Other',
    ], ['prompt' => 'Select Event Type']) ?>

    <?= $form->field($model, 'location')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'start_time')->textInput(['type' => 'datetime-local']) ?>

    <?= $form->field($model, 'end_time')->textInput(['type' => 'datetime-local']) ?>

    <?= $form->field($model, 'total_seats')->textInput() ?>

    <?= $form->field($model, 'available_seats')->textInput() ?>

    <?= $form->field($model, 'price')->textInput(['type' => 'number', 'step' => '0.01']) ?>

    <?= $form->field($model, 'status')->dropDownList([
        1 => 'Active',
        0 => 'Cancelled'
    ]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
