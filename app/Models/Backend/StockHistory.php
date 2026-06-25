<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockHistory extends Model
{
    use HasFactory;
    protected $fillable = [
        'product_id',
        'old_qty',
        'new_qty',
        'change',
        'reason',
        'old_p_price',
        'new_p_price',
        'old_s_price',
        'new_s_price',
        ];
    // ✅ Make sure timestamps is true
    public $timestamps = true;

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

}
