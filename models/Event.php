<?php
namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Event extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%event}}';
    }

    public function rules()
{
    return [
        [['title', 'location', 'start_time', 'end_time', 'total_seats', 'price', 'event_type'], 'required'],
        [['total_seats', 'available_seats'], 'integer'],
        [['price'], 'number'],
        [['start_time', 'end_time'], 'safe'],
        [['status'], 'integer'],
        [['event_type'], 'string', 'max' => 255],
    ];
}

public function attributeLabels()
{
    return [
        'id' => 'ID',
        'title' => 'Title',
        'event_type' => 'Event Type',
        'location' => 'Location',
        'start_time' => 'Start Time',
        'end_time' => 'End Time',
        'total_seats' => 'Total Seats',
        'available_seats' => 'Available Seats',
        'price' => 'Price',
        'status' => 'Status',
    ];
}


    // Automatically set available_seats when total_seats is set or updated
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($insert) {
                // On creation, available seats = total seats
                $this->available_seats = $this->total_seats;
            } else {
                // On update, if total_seats changed and available_seats > total_seats, adjust it
                if ($this->available_seats > $this->total_seats) {
                    $this->available_seats = $this->total_seats;
                }
            }
            return true;
        }
        return false;
    }

    // Buy ticket method
    public function buyTicket($quantity = 1)
    {
        if ($quantity <= 0) return false;
        if ($this->available_seats >= $quantity) {
            $this->available_seats -= $quantity;
            return $this->save(false);
        }
        return false;
    }
}
