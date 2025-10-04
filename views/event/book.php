<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Booking $model */
/** @var app\models\Event $event */

$this->title = 'Book Event: ' . $event->title;
?>
<h1><?= Html::encode($this->title) ?></h1>

<div class="event-book">
    <p><strong>Event:</strong> <?= Html::encode($event->title) ?></p>
    <p><strong>Location:</strong> <?= Html::encode($event->location) ?></p>
    <p><strong>Available Seats:</strong> <?= $event->available_seats ?></p>
    <p><strong>Price per Seat:</strong> <?= 'Rs. ' . number_format($event->price, 2) ?></p>

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'seats_booked')->input('number', ['min' => 1, 'max' => $event->available_seats]) ?>

    <div id="total-price" class="alert alert-info" style="display:none;">
        Total Price: <strong id="price-value"></strong>
    </div>

    <div class="form-group">
        <?= Html::submitButton('Confirm Booking', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>

<?php
// Small JS to calculate total price live
$price = $event->price;
$js = <<<JS
    let seatInput = document.getElementById("booking-seats_booked");
    let totalDiv = document.getElementById("total-price");
    let priceValue = document.getElementById("price-value");

    seatInput.addEventListener("input", function() {
        let seats = parseInt(this.value) || 0;
        if (seats > 0) {
            let total = seats * $price;
            priceValue.textContent = "Rs. " + total.toFixed(2);
            totalDiv.style.display = "block";
        } else {
            totalDiv.style.display = "none";
        }
    });
JS;
$this->registerJs($js);
?>
