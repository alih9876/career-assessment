<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestAttempt extends Model
{
    use HasFactory;
    protected $table = 'test_attempts';
    protected $fillable = [
        'test_id',
        'user_id',
        'credit_id',
        'question_id',
        'start_time',
        'current_time',
        'end_time',
        'is_complete',
        'is_unfinished',
        'total_questions',
        'questions_submitted',
        'vr_obtained',
        'vr_total',
        'vr_report_level',
        'vr_level',
        'fw_obtained',
        'fw_total',
        'fw_report_level',
        'fw_level',
        'nr_obtained',
        'nr_total',
        'nr_report_level',
        'nr_level',
        'spatial_obtained',
        'spatial_total',
        'spatial_report_level',
        'spatial_level',
        'created_at',
        'updated_at'
    ];
    
    public function test()
    {
        return $this->belongsTo(Quiz::class,'test_id');
    }


    public function user()
    {
        return $this->belongsTo(EndUser::class,'user_id');
    }

    public function credit()
    {
        return $this->belongsTo(QuizCredit::class,'credit_id');
    }

    public function question()
    {
        return $this->belongsTo(QuizQuestion::class,'question_id');
    }

}
