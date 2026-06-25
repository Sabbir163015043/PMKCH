<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employed extends Model
{
    public function designation()
    {
        return $this->belongsTo(Designation::class, 'designation_id');
    }
    public function zone_id()
    {
        return $this->belongsTo(Designation::class, 'zone_id');
    }

}
