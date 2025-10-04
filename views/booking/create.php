<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Book: ' . $event->title;
?>
<h1><?= Html::encode($this->title) ?></h1>

<p>Available seats: <?= $event->available_seats ?></p>

<?php $form = ActiveForm::begin(); ?>
<?= $form->field($model,'seats_booked')->input('number',['min'=>1,'max'=>$event->available_seats]) ?>
<div class="form-group"><?= Html::submitButton('Book',['class'=>'btn btn-success']) ?></div>
<?php ActiveForm::end(); ?>
