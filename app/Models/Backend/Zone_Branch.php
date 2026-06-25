<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Zone_Branch extends Model
{
    public function users()
    {
        return $this->hasMany(User::class, 'branch_id');
    }
}
