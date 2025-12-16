<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Transaction extends Model
{
   protected $fillable = [
    'user_id',
    'customer_name',
    'total',
    'payment_method',
    'payment_info',
    'cash_given', // baru
    'change'      // baru
];


    public function items()
    {
        return $this->hasMany(TransactionItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ⏰ Format waktu WIB
    public function getCreatedAtWibAttribute()
    {
        return Carbon::parse($this->created_at)
            ->timezone('Asia/Jakarta')
            ->format('d M Y • H:i');
    }
}
