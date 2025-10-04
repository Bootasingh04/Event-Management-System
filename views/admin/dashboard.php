<?php
/** @var yii\web\View $this */
$this->title = 'Admin Dashboard';
?>
<h1><?= $this->title ?></h1>
<p>Welcome, <?= Yii::$app->admin->identity->username ?>!</p>
<p>Here you can manage events, view bookings, and perform admin actions.</p>

<div class="mt-4">
    <?= \yii\helpers\Html::a('Manage Events', ['/event/index'], ['class'=>'btn btn-primary']) ?>
    <?= \yii\helpers\Html::a('View Bookings', ['/booking/index'], ['class'=>'btn btn-secondary']) ?>
</div>
