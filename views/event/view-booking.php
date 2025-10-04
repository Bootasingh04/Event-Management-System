<?php
use yii\helpers\Html;
$this->title = 'Booking #' . $model->id;
?>
<h1><?= Html::encode($this->title) ?></h1>

<p>Event: <?= Html::a(Html::encode($model->event->title), ['/event/view','id'=>$model->event->id]) ?></p>
<p>Seats: <?= $model->seats_booked ?></p>
<p>Total Price: <?= number_format($model->total_price, 2) ?></p>
<p>Status: <?= Html::encode($model->status) ?></p>
<p>Booked at: <?= !empty($model->created_at) && is_numeric($model->created_at) ? date('Y-m-d H:i', $model->created_at) : Html::encode($model->booking_date) ?></p>

<?php if ($model->user_id === Yii::$app->user->id && $model->status === 'confirmed'): ?>
    <?= Html::a('Cancel Booking', ['cancel-booking','id'=>$model->id], ['class'=>'btn btn-danger','data-method'=>'post','data-confirm'=>'Are you sure?']) ?>
<?php endif; ?>
