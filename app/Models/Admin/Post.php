<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'cat_id',
        'title',
        'slug',
        'details',
        'post_date',
        'post_time',
        'feature_image',
        'another_image',
        'status',
    ];
}
