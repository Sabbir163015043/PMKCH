<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Backend\PatientProfile;
use App\Models\Backend\Product;
use App\Models\User;

class Prescription extends Model
{
    public function patient()
        {
            return $this->belongsTo(PatientProfile::class,'member_id');
        }

        public function product()
        {
            return $this->belongsTo(Product::class,'product_id');
        }
        public function user() {
            return $this->belongsTo(User::class, 'user_id');
        }
        public function member()
        {
            return $this->belongsTo(PatientProfile::class, 'member_id');
        }
}
