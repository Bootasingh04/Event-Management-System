<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "booking".
 *
 * @property int $id
 * @property int $user_id
 * @property int $event_id
 * @property int $seats_booked
 * @property string|null $booking_date
 * @property string $status
 * @property int $created_at
 * @property int $updated_at
 * @property float $total_price
 *
 * @property Event $event
 * @property User $user
 */
class Booking extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'booking';
    }

    public function rules()
    {
        return [
            [['seats_booked'], 'default', 'value' => 1],
            [['status'], 'default', 'value' => 'confirmed'],
            [['user_id', 'event_id', 'created_at', 'updated_at', 'seats_booked'], 'required'],
            [['user_id', 'event_id', 'seats_booked', 'created_at', 'updated_at'], 'integer'],
            [['booking_date'], 'safe'],
            [['status'], 'string', 'max' => 20],
            [['total_price'], 'number'],
            [['event_id'], 'exist', 'skipOnError' => true, 'targetClass' => Event::class, 'targetAttribute' => ['event_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'event_id' => 'Event ID',
            'seats_booked' => 'Seats Booked',
            'booking_date' => 'Booking Date',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'total_price' => 'Total Price',
        ];
    }

    public function getEvent()
    {
        return $this->hasOne(Event::class, ['id' => 'event_id']);
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
}
