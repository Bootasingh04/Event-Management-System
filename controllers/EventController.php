<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\data\Pagination;
use app\models\Event;
use app\models\Booking;

class EventController extends Controller
{
    /**
     * List all events with optional type filter and search.
     *
     * GET parameters:
     *  - type (string) : event_type to filter
     *  - search (string) : free text search on title/location/type/description
     */
    public function actionIndex($type = null, $search = null)
    {
        $query = Event::find()->orderBy(['start_time' => SORT_ASC]);

        if (!empty($type)) {
            $query->andWhere(['event_type' => $type]);
        }

        if (!empty($search)) {
            $query->andWhere([
                'or',
                ['like', 'title', $search],
                ['like', 'location', $search],
                ['like', 'event_type', $search],
                ['like', 'description', $search],
            ]);
        }

        $countQuery = clone $query;
        $pagination = new Pagination([
            'totalCount' => $countQuery->count(),
            'pageSize' => 6,
        ]);

        $events = $query
            ->offset($pagination->offset)
            ->limit($pagination->limit)
            ->all();

        // Get types list — prefer EventType model if present, otherwise fall back to distinct event values
        $types = [];
        if (class_exists(\app\models\EventType::class)) {
            $types = \app\models\EventType::find()->select('name')->orderBy('name')->column();
        }
        if (empty($types)) {
            $types = Event::find()->select('event_type')->distinct()->where(['not', ['event_type' => null]])->column();
        }

        return $this->render('index', [
            'events' => $events,
            'pagination' => $pagination,
            'types' => $types,
            'selectedType' => $type,
            'search' => $search,
        ]);
    }

    // view
    public function actionView($id)
    {
        $model = $this->findModel($id);
        return $this->render('view', ['model' => $model]);
    }

    // create (admin only)
    public function actionCreate()
    {
        if (Yii::$app->admin->isGuest) {
            throw new ForbiddenHttpException('Only admins can create events.');
        }

        $model = new Event();
        $model->created_by = Yii::$app->admin->id;
        $model->created_at = time();
        $model->updated_at = time();

        if ($model->load(Yii::$app->request->post())) {
            if ($model->available_seats === null) {
                $model->available_seats = $model->total_seats;
            }
            if ($model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('create', ['model' => $model]);
    }

    // update (only creator)
    public function actionUpdate($id)
    {
        if (Yii::$app->admin->isGuest) {
            throw new ForbiddenHttpException('Only admins can update events.');
        }

        $model = $this->findModel($id);

        if ($model->created_by != Yii::$app->admin->id) {
            throw new ForbiddenHttpException('You can only update events you created.');
        }

        $model->updated_at = time();

        if ($model->load(Yii::$app->request->post())) {
            if ($model->available_seats > $model->total_seats) {
                $model->available_seats = $model->total_seats;
            }
            if ($model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', ['model' => $model]);
    }

    // delete (only creator)
    public function actionDelete($id)
    {
        if (Yii::$app->admin->isGuest) {
            throw new ForbiddenHttpException('Only admins can delete events.');
        }

        $model = $this->findModel($id);

        if ($model->created_by != Yii::$app->admin->id) {
            throw new ForbiddenHttpException('You can only delete events you created.');
        }

        $model->delete();
        return $this->redirect(['index']);
    }

    // book (user)
    public function actionBook($id)
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['/site/login']);
        }

        $event = $this->findModel($id);

        $model = new Booking();
        $model->user_id = Yii::$app->user->id;
        $model->event_id = $event->id;
        $model->status = 'confirmed';
        $model->created_at = time();
        $model->updated_at = time();

        if ($model->load(Yii::$app->request->post())) {
            $quantity = (int)$model->seats_booked;
            if ($quantity <= 0 || $quantity > $event->available_seats) {
                Yii::$app->session->setFlash('error', 'Invalid number of seats.');
            } else {
                $transaction = Yii::$app->db->beginTransaction();
                try {
                    $event->available_seats -= $quantity;
                    if (!$event->save(false)) {
                        throw new \Exception('Failed to update event seats.');
                    }

                    $totalPrice = round($quantity * (float)$event->price, 2);
                    $model->total_price = $totalPrice;
                    $model->booking_date = date('Y-m-d H:i:s');
                    $model->created_at = time();
                    $model->updated_at = time();

                    if (!$model->save(false)) {
                        throw new \Exception('Failed to save booking.');
                    }

                    $transaction->commit();

                    Yii::$app->session->setFlash('success', "Successfully booked $quantity ticket(s) for {$event->title}. Total: ₹" . number_format($totalPrice, 2));
                    return $this->redirect(['my-tickets']);
                } catch (\Throwable $e) {
                    $transaction->rollBack();
                    Yii::error($e->getMessage());
                    Yii::$app->session->setFlash('error', 'Booking failed. Please try again.');
                }
            }
        }

        return $this->render('book', [
            'model' => $model,
            'event' => $event,
        ]);
    }

    // my tickets
    public function actionMyTickets()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['/site/login']);
        }

        $bookings = Booking::find()
            ->where(['user_id' => Yii::$app->user->id])
            ->with('event')
            ->all();

        return $this->render('my-tickets', ['bookings' => $bookings]);
    }

    // cancel
    public function actionCancelBooking($id)
    {
        $booking = Booking::find()
            ->where(['id' => $id, 'user_id' => Yii::$app->user->id])
            ->one();

        if (!$booking) {
            throw new NotFoundHttpException('Booking not found.');
        }

        $event = $booking->event;
        $event->available_seats += $booking->seats_booked;
        $event->save(false);

        $booking->status = 'cancelled';
        $booking->save(false);

        Yii::$app->session->setFlash('success', 'Booking cancelled successfully.');
        return $this->redirect(['my-tickets']);
    }

    // find
    protected function findModel($id)
    {
        if (($model = Event::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Event not found.');
    }
}
