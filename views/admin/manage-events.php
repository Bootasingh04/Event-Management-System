<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Manage My Events';
?>

<h1><?= Html::encode($this->title) ?></h1>

<div class="mb-3">
    <form method="get" action="<?= Url::to(['admin/manage-events']) ?>" class="d-flex align-items-center flex-wrap">
        <input type="text" name="search" value="<?= Html::encode($search ?? '') ?>" placeholder="Search my events (title, location, type...)" class="form-control me-2 mb-2" style="min-width:220px;max-width:420px;">
        <button type="submit" class="btn btn-primary me-2 mb-2">Search</button>
        <?= Html::a('Create Event', ['create'], ['class' => 'btn btn-success mb-2']) ?>
    </form>
</div>

<div class="row g-4">
    <?php if (empty($events)): ?>
        <div class="col-12"><div class="alert alert-info">No events found.</div></div>
    <?php endif; ?>

    <?php foreach ($events as $event): ?>
        <div class="col-sm-6 col-md-4">
            <div class="card h-100">
                <div class="card-body position-relative">
                    <h5 class="card-title"><?= Html::encode($event->title) ?></h5>
                    <div class="mb-2">
                        <span class="badge bg-secondary"><?= Html::encode($event->event_type ?: '—') ?></span>
                    </div>
                    <p class="mb-1 text-muted">Location: <?= Html::encode($event->location) ?></p>
                    <p class="mb-1 text-muted small">Start: <?= $event->start_time ? date('Y-m-d H:i', strtotime($event->start_time)) : '-' ?></p>
                    <p class="mb-2 small">Seats: <?= (int)$event->available_seats ?> available / <?= (int)$event->total_seats ?> total</p>

                    <?= Html::a('', ['view', 'id' => $event->id], ['class' => 'stretched-link']) ?>
                </div>

                <div class="card-footer bg-transparent border-top-0 pt-0">
                    <div class="d-flex justify-content-between">
                        <div>
                            <?= Html::a('View', ['view', 'id' => $event->id], ['class' => 'btn btn-sm btn-primary me-1']) ?>
                            <?= Html::a('Update', ['update', 'id' => $event->id], ['class' => 'btn btn-sm btn-warning me-1']) ?>
                            <?= Html::a('Delete', ['delete', 'id' => $event->id], [
                                'class' => 'btn btn-sm btn-danger',
                                'data-method' => 'post',
                                'data-confirm' => 'Are you sure?'
                            ]) ?>
                        </div>
                        <small class="text-muted"><?= $event->status == 1 ? 'Active' : 'Cancelled' ?></small>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
