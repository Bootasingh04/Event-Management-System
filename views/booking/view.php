<?php
use yii\helpers\Html;
$this->title = 'Booking #' . $model->id;
?>
<h1><?= Html::encode($this->title) ?></h1>

<p>Event: <?= Html::a(Html::encode($model->event->title), ['/event/view','id'=>$model->event->id]) ?></p>
<p>Seats: <?= $model->seats_booked ?></p>
<p>Status: <?= $model->status ?></p>
<p>Booked at: <?= date('Y-m-d H:i:s', $model->created_at) ?></p>

<?php if ($model->user_id === Yii::$app->user->id && $model->status === 'confirmed'): ?>
    <?= Html::a('Cancel Booking', ['/booking/cancel','id'=>$model->id], ['class'=>'btn btn-danger','data-method'=>'post','data-confirm'=>'Are you sure?']) ?>
<?php endif; ?>
