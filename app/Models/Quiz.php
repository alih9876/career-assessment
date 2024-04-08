<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;
    protected $table = 'quiz';
    protected $fillable = [
        'title',
        'title_ur',
        'description',
        'description_ur',
        'instruction',
        'instruction_ur',
        'type',
        'test_type',
        'accepted_percentage',
        'allowed_time',
        'created_at',
        'updated_at'
    ];

    public function quiz_questions()
    {
        return $this->hasMany(QuizQuestion::class,'quiz_id');
    }

    public function test_credits()
    {
        return $this->hasMany(TestCredit::class,'test_id');
    }


    public function test_result_data()
    {
        return $this->hasMany(TestResultData::class,'test_id');
    }

    public function quiz_credits()
    {
        return $this->hasMany(QuizCredit::class,'quiz_id');
    }

    public function test_attempts()
    {
        return $this->hasMany(TestAttempt::class,'test_id');
    }

    public function test_submissions()
    {
        return $this->hasMany(TestSubmission::class,'test_id');
    }


}
