<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    const COURSES = ['Повышение квалификации', 'Профессиональная переподготовка', 'Охрана труда'];
    const PAYMENTS = ['Банковская карта', 'Банковский перевод'];
    const STATUSES = ['Новая', 'Идет обучение', 'Обучение завершено'];

    protected $fillable = ['course', 'starts_on', 'payment', 'user_id'];
    protected $casts = ['starts_on' => 'date'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
