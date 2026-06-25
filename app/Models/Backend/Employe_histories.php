<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employe_histories extends Model
{
    protected $fillable = [

    'employee_id',
    'designation_id',
    'zone_id',
    'branch_id',
    'start_date',
    'end_date',
    'remarks',
    'is_current',

];
    public function employee()
    {
        return $this->belongsTo(Employed::class, 'employee_id');
    }

     public function designation()
    {
        return $this->belongsTo(Designation::class, 'designation_id');
    }
    public function branch()
    {
        return $this->belongsTo(Zone_Branch::class, 'branch_id');
    }
    public function zone()
    {
        return $this->belongsTo(Zone_Branch::class, 'zone_id');
    }
}
