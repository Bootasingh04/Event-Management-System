<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Admin;

class AdminController extends Controller
{
    public function actionSignup()
    {
        $model = new Admin();
        $model->scenario = 'create';

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->admin->login($model);
            return $this->redirect(['dashboard']);
        }

        return $this->render('signup', ['model' => $model]);
    }

    public function actionLogin()
    {
        $model = new Admin();

        if ($model->load(Yii::$app->request->post())) {
            $admin = Admin::findOne(['email' => $model->email]);
            if ($admin && $admin->validatePassword($model->password)) {
                Yii::$app->admin->login($admin);
                return $this->redirect(['dashboard']);
            } else {
                Yii::$app->session->setFlash('error', 'Invalid admin credentials.');
            }
        }

        return $this->render('login', ['model' => $model]);
    }

    public function actionViewBookings()
    {
        if (Yii::$app->admin->isGuest) {
            return $this->redirect(['login']);
        }

        $adminId = Yii::$app->admin->id;

        $bookings = \app\models\Booking::find()
            ->joinWith(['event', 'user'])
            ->where(['event.created_by' => $adminId])
            ->all();

        return $this->render('view-bookings', [
            'bookings' => $bookings,
        ]);
    }

    // Manage events created by this admin with optional search
    public function actionManageEvents($search = null)
    {
        if (Yii::$app->admin->isGuest) {
            return $this->redirect(['login']);
        }

        $adminId = Yii::$app->admin->id;

        $query = \app\models\Event::find()->where(['created_by' => $adminId]);

        if (!empty($search)) {
            $query->andWhere([
                'or',
                ['like', 'title', $search],
                ['like', 'location', $search],
                ['like', 'event_type', $search],
                ['like', 'description', $search],
            ]);
        }

        $events = $query->orderBy(['start_time' => SORT_ASC])->all();

        return $this->render('manage-events', [
            'events' => $events,
            'search' => $search,
        ]);
    }

    public function actionLogout()
    {
        Yii::$app->admin->logout();
        return $this->goHome();
    }

    public function actionDashboard()
    {
        if (Yii::$app->admin->isGuest) {
            return $this->redirect(['login']);
        }

        return $this->render('dashboard');
    }
}
