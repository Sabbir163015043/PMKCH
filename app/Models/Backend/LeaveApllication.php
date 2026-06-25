<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
Use App\Models\User;

class LeaveApllication extends Model
{
   public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
