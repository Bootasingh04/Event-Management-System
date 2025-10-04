<?php
use yii\helpers\Html;
$this->title = 'My Bookings';
?>
<h1><?= Html::encode($this->title) ?></h1>

<ul>
<?php foreach ($bookings as $b): ?>
    <li>
        <?= Html::a(Html::encode($b->event->title), ['/booking/view','id'=>$b->id]) ?>
        — seats: <?= $b->seats_booked ?> — status: <?= $b->status ?>
    </li>
<?php endforeach; ?>
</ul>
