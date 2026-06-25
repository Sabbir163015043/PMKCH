<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Backend\Attendance;
use App\Models\Backend\Zone_Branch;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'role_id',
        'name',
        'username',
        'phone',
        'email',
        'birthday',
        'gender',
        'present_address',
        'permanent_address',
        'password',
        'image',
        'status',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];
    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];


    public function role()
    {
        return $this->belongsTo('App\Models\Admin\Role');
    }
    public function attendances()
    {
        return $this->hasMany(Attendance::class,'user_id');
    }
        public function zone()
    {
        return $this->belongsTo(Zone_Branch::class, 'zone_id');
    }

    public function branch()
    {
            return $this->belongsTo(Zone_Branch::class, 'branch_id');
    }
}
