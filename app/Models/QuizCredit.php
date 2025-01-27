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
        'used',
        'free',
        'completed',
        'finished',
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


    public function user()
    {
        return $this->belongsTo(EndUser::class, 'user_id');
    }


    public function test_attempts()
    {
        return $this->hasMany(TestAttempt::class,'credit_id');
    }


    public function test_credits()
    {
        return $this->hasMany(TestCredit::class,'credit_id');
    }


    public function test_submissions()
    {
        return $this->hasMany(TestSubmission::class,'credit_id');
    }

    public function complete_attempts()
    {
        return $this->hasMany(CompleteAttempt::class,'credit_id');
    }


    public function quiz()
    {
        return $this->belongsTo(Quiz::class, 'quiz_id');
    }



}
