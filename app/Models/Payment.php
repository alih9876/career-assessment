<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'quizes',
        'total_amount',
        'receipt_file',
        'created_by',
        'created_at',
        'month',
        'updated_at'
    ];

    public function user()
    {
        return $this->belongsTo(EndUser::class, 'user_id');
    }


    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

}
