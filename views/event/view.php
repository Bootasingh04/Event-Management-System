<?php
use yii\helpers\Html;

$this->title = $model->title;
?>

<h1><?= Html::encode($this->title) ?></h1>

<p><strong>Event Type:</strong> <?= Html::encode($model->event_type) ?></p>
<p><strong>Location:</strong> <?= Html::encode($model->location) ?></p>
<p><strong>Start Time:</strong> <?= date('Y-m-d H:i', strtotime($model->start_time)) ?></p>
<p><strong>End Time:</strong> <?= date('Y-m-d H:i', strtotime($model->end_time)) ?></p>
<p><strong>Total Seats:</strong> <?= $model->total_seats ?></p>
<p><strong>Available Seats:</strong> <?= $model->available_seats ?></p>
<p><strong>Price:</strong> ₹<?= number_format($model->price, 2) ?></p>
<p><strong>Status:</strong> <?= $model->status == 1 ? 'Active' : 'Cancelled' ?></p>
<p><strong>Description:</strong> <?= Html::encode($model->description) ?></p>

<div class="mt-3 btn-group" role="group">
    <?= Html::a('View All Events', ['index'], ['class' => 'btn btn-outline-secondary']) ?>

    <?php if (!Yii::$app->admin->isGuest && $model->created_by == Yii::$app->admin->id): ?>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-warning']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data-method' => 'post',
            'data-confirm' => 'Are you sure you want to delete this event?'
        ]) ?>
    <?php elseif (!Yii::$app->user->isGuest && $model->available_seats > 0 && $model->status == 1): ?>
        <?= Html::a('Book Now', ['book', 'id' => $model->id], ['class' => 'btn btn-success']) ?>
    <?php endif; ?>
</div>
