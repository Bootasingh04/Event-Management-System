<?php
use yii\helpers\Html;

$this->title = 'Bookings for My Events';
?>

<h1><?= Html::encode($this->title) ?></h1>

<?php if (empty($bookings)): ?>
    <div class="alert alert-info">No bookings found for your events.</div>
<?php else: ?>
    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>Event</th>
                <th>User</th>
                <th>Seats</th>
                <th>Total Price</th>
                <th>Booking Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($bookings as $booking): ?>
                <tr>
                    <td><?= Html::encode($booking->event->title) ?></td>
                    <td><?= Html::encode($booking->user->username) ?></td>
                    <td><?= $booking->seats_booked ?></td>
                    <td><?= number_format($booking->total_price, 2) ?></td>
                    <td><?= !empty($booking->created_at) && is_numeric($booking->created_at) ? date('Y-m-d H:i', $booking->created_at) : Html::encode($booking->booking_date) ?>
                    </td>
                    <td><?= Html::encode($booking->status) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>

    </table>
<?php endif; ?>