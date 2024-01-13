<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizQuestion extends Model
{
    use HasFactory;
    protected $table = 'quiz_questions';
    protected $fillable = [
        'quiz_id',
        'type',
        'question',
        'option_a',
        'option_b',
        'option_c',
        'option_d',
        'correct_option',
        'created_at',
        'updated_at'
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class,'quiz_id');
    }


    public function test_attempts()
    {
        return $this->hasMany(TestAttempt::class,'question_id');
    }


    public function test_submissions()
    {
        return $this->hasMany(TestSubmission::class,'question_id');
    }

}
