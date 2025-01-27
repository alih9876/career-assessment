<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompleteAttempt extends Model
{
    use HasFactory;
    protected $table = 'complete_attempts';
    protected $fillable = [
        'credit_id',
        'user_id',
        'report_sent',
        'status',
        'completed_at',
        'created_at',
        'updated_at'
    ];

    public function user()
    {
        return $this->belongsTo(EndUser::class, 'user_id');
    }


    public function credit()
    {
        return $this->belongsTo(QuizCredit::class, 'user_id');
    }


}
