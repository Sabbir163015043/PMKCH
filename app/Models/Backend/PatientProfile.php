<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Backend\Prescription;

class PatientProfile extends Model
{
    public function prescriptions()
{
    return $this->hasMany(Prescription::class, 'member_id');
}
}
