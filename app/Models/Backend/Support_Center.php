<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
Use App\Models\User;

class Support_Center extends Model
{
    public function user()
    {
         return $this->belongsTo(User::class, 'user_cre');
    }
}
