<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizCredit extends Model
{
    use HasFactory;
    protected $table = 'quiz_credits';
    protected $fillable = [
        'quiz_id',
        'user_id',
        'receipt_file',
        'used',
        'free',
        'option_c',
        'option_d',
        'correct_option',
        'created_at',
        'created_by',
        'updated_at'
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }


}
