<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestSubmission extends Model
{
    use HasFactory;
    protected $table = 'test_submissions';

    protected $fillable = [
        'question_id',
        'user_id',
        'test_id',
        'credit_id',
        'option_id',
        'user_answer',
        'is_correct',
        'created_at',
        'updated_at'
    ];

    public function user()
    {
        return $this->belongsTo(EndUser::class,'user_id');
    }

    public function test()
    {
        return $this->belongsTo(Quiz::class,'test_id');
    }


    public function credit()
    {
        return $this->belongsTo(QuizCredit::class,'credit_id');
    }


    public function option()
    {
        return $this->belongsTo(QuestionOption::class,'option_id');
    }



    public function question()
    {
        return $this->belongsTo(QuizQuestion::class,'question_id');
    }
    
}

