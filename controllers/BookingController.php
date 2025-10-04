<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Booking;
use app\models\Event;
use yii\filters\AccessControl;

class BookingController extends Controller
{
    public function behaviors()
    {
        return [
            'access'=>[
                'class'=>AccessControl::class,
                'only'=>['create','index','view','cancel'],
                'rules'=>[['allow'=>true,'roles'=>['@']]],
            ],
        ];
    }

    public function actionIndex()
    {
        $bookings = Booking::find()->where(['user_id'=>Yii::$app->user->id])->orderBy(['created_at'=>SORT_DESC])->all();
        return $this->render('index',['bookings'=>$bookings]);
    }

    public function actionView($id)
    {
        $booking = Booking::findOne($id);
        if (!$booking) throw new \yii\web\NotFoundHttpException;
        if ($booking->user_id !== Yii::$app->user->id) throw new \yii\web\ForbiddenHttpException;
        return $this->render('view',['model'=>$booking]);
    }

    public function actionCreate($event_id)
    {
        $event = Event::findOne($event_id);
        if (!$event) throw new \yii\web\NotFoundHttpException('Event not found.');

        $model = new Booking();
        $model->user_id = Yii::$app->user->id;
        $model->event_id = $event_id;
        $model->seats_booked = 1;

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            $seats = (int)$model->seats_booked;
            $db = Yii::$app->db;
            $transaction = $db->beginTransaction();
            try {
                // atomic decrement
                $updated = $db->createCommand('UPDATE {{%event}} SET available_seats = available_seats - :seats WHERE id = :id AND available_seats >= :seats', [
                    ':seats'=>$seats, ':id'=>$event_id
                ])->execute();

                if ($updated == 0) {
                    throw new \Exception('Not enough seats available.');
                }

                $model->status = 'confirmed';
                $model->created_at = time();
                $model->updated_at = time();
                if (!$model->save(false)) throw new \Exception('Could not save booking.');

                $transaction->commit();
                Yii::$app->session->setFlash('success','Booking confirmed.');
                return $this->redirect(['view','id'=>$model->id]);
            } catch (\Exception $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('error',$e->getMessage());
            }
        }

        return $this->render('create',['model'=>$model,'event'=>$event]);
    }

    public function actionCancel($id)
    {
        $booking = Booking::findOne($id);
        if (!$booking) throw new \yii\web\NotFoundHttpException;
        if ($booking->user_id !== Yii::$app->user->id) throw new \yii\web\ForbiddenHttpException;

        $db = Yii::$app->db;
        $transaction = $db->beginTransaction();
        try {
            $db->createCommand('UPDATE {{%event}} SET available_seats = available_seats + :seats WHERE id = :id', [
                ':seats' => $booking->seats_booked,
                ':id' => $booking->event_id,
            ])->execute();

            $booking->status = 'cancelled';
            $booking->updated_at = time();
            $booking->save(false);

            $transaction->commit();
            Yii::$app->session->setFlash('success','Booking cancelled and seats restored.');
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::$app->session->setFlash('error','Could not cancel booking.');
        }

        return $this->redirect(['index']);
    }
}
