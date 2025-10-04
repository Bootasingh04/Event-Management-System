<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\LinkPager;

$this->title = 'Events';
?>

<h1><?= Html::encode($this->title) ?></h1>

<!-- Combined Type Filter + Search -->
<div class="mb-4">
    <form method="get" action="<?= Url::to(['event/index']) ?>" class="d-flex align-items-center flex-wrap">
        <select name="type" class="form-select me-2 mb-2" style="width:220px;">
            <option value="">All Types</option>
            <?php foreach ($types as $t): ?>
                <option value="<?= Html::encode($t) ?>" <?= ($selectedType == $t) ? 'selected' : '' ?>>
                    <?= Html::encode($t) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <input type="text" name="search" value="<?= Html::encode($search ?? '') ?>"
               placeholder="Search title, location, type or description..." class="form-control me-2 mb-2" style="min-width:240px; max-width:420px;">

        <button type="submit" class="btn btn-primary me-2 mb-2">Filter</button>

        <?php if (!Yii::$app->admin->isGuest): ?>
            <?= Html::a('Create Event', ['create'], ['class' => 'btn btn-success mb-2']) ?>
        <?php endif; ?>
    </form>
</div>

<!-- Cards grid: 3 per row on md (col-md-4), 2 per row on sm (col-sm-6) -->
<div class="row g-4">
    <?php if (empty($events)): ?>
        <div class="col-12">
            <div class="alert alert-info">No events found.</div>
        </div>
    <?php endif; ?>

    <?php foreach ($events as $event): ?>
        <div class="col-sm-6 col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body position-relative">
                    <!-- clickable area: use stretched-link to make card body click to view -->
                    <h5 class="card-title mb-1"><?= Html::encode($event->title) ?></h5>

                    <div class="mb-2">
                        <span class="badge bg-secondary me-1"><?= Html::encode($event->event_type ?: '—') ?></span>
                        <?php if ($event->status != 1): ?>
                            <span class="badge bg-danger">Cancelled</span>
                        <?php endif; ?>
                    </div>

                    <p class="mb-1 text-muted">
                        <strong>Location:</strong> <?= Html::encode($event->location) ?>
                    </p>

                    <p class="mb-1 text-muted small">
                        <strong>When:</strong>
                        <?= $event->start_time ? date('Y-m-d H:i', strtotime($event->start_time)) : '-' ?>
                        <?php if ($event->end_time): ?>
                            &nbsp;–&nbsp; <?= date('Y-m-d H:i', strtotime($event->end_time)) ?>
                        <?php endif; ?>
                    </p>

                    <p class="mb-2 text-muted small">
                        <strong>Seats:</strong>
                        <?= (int)$event->available_seats ?> available / <?= (int)$event->total_seats ?> total
                    </p>

                    <p class="mb-0 fw-semibold">Price: <span class="text-success">₹<?= number_format($event->price, 2) ?></span></p>

                    <!-- make whole card body clickable to the view page (stretched-link) -->
                    <?= Html::a('', ['view', 'id' => $event->id], ['class' => 'stretched-link', 'title' => 'View details']) ?>
                </div>

                <div class="card-footer bg-transparent border-top-0 pt-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <?php if (!Yii::$app->admin->isGuest && $event->created_by == Yii::$app->admin->id): ?>
                                <?= Html::a('Update', ['update', 'id' => $event->id], ['class' => 'btn btn-sm btn-outline-warning me-1']) ?>
                                <?= Html::a('Delete', ['delete', 'id' => $event->id], [
                                    'class' => 'btn btn-sm btn-outline-danger',
                                    'data-method' => 'post',
                                    'data-confirm' => 'Are you sure you want to delete this event?'
                                ]) ?>
                            <?php elseif (!Yii::$app->user->isGuest && $event->available_seats > 0 && $event->status == 1): ?>
                                <?= Html::a('Book', ['book', 'id' => $event->id], ['class' => 'btn btn-sm btn-success']) ?>
                            <?php else: ?>
                                <?= Html::a('View', ['view', 'id' => $event->id], ['class' => 'btn btn-sm btn-primary']) ?>
                            <?php endif; ?>
                        </div>

                        <small class="text-muted"><?= $event->status == 1 ? 'Open' : 'Closed' ?></small>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Pagination -->
<div class="d-flex justify-content-center mt-4">
    <?= LinkPager::widget(['pagination' => $pagination]) ?>
</div>
