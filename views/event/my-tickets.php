<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\LinkPager;

$this->title = 'My Bookings';
?>

<h1><?= Html::encode($this->title) ?></h1>

<?php if (empty($bookings)): ?>
    <p>You have not booked any tickets yet.</p>
<?php else: ?>
    <table class="table table-striped table-bordered">
        <thead>
        <tr>
            <th>Event</th>
            <th>Location</th>
            <th>Start Time</th>
            <th>End Time</th>
            <th>Seats Booked</th>
            <th>Price per Ticket (Rs.)</th>
            <th>Total Price (Rs.)</th>
            <th>Status</th>
            <th>Booking Date</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($bookings as $booking): ?>
            <tr>
                <td><?= Html::encode($booking->event->title) ?></td>
                <td><?= Html::encode($booking->event->location) ?></td>
                <td><?= date('Y-m-d H:i', strtotime($booking->event->start_time)) ?></td>
                <td><?= date('Y-m-d H:i', strtotime($booking->event->end_time)) ?></td>
                <td><?= $booking->seats_booked ?></td>
                <td><?= number_format($booking->event->price, 2) ?></td>
                <td><?= number_format($booking->total_price, 2) ?></td>
                <td><?= ucfirst($booking->status) ?></td>
                <td><?= $booking->booking_date ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Optional pagination if needed -->
    <?php /* echo LinkPager::widget([
        'pagination' => $pagination,
        'options' => ['class' => 'pagination'],
        'linkOptions' => ['class' => 'page-link'],
        'prevPageLabel' => '«',
        'nextPageLabel' => '»',
    ]) */ ?>
<?php endif; ?>
