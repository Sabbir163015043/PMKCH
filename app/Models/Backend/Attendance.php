<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Attendance extends Model
{
    protected $fillable = [
        'user_id',
        'attendance_date',
        'check_in',
        'check_out',
        'status',
        'late_status',
        'late_minutes',
        'work_duration',
        'remarks',
        'checkin_image',
        'checkout_image',

        'checkin_latitude',
        'checkin_longitude',

        'checkout_latitude',
        'checkout_longitude',
        ];


    public function user()
        {
            return $this->belongsTo(User::class,'user_id');
        }
}
