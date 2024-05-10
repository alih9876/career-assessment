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
        'submission_percentage',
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
        'vr_percent',
        'fw_obtained',
        'fw_total',
        'fw_report_level',
        'fw_level',
        'fw_percent',
        'nr_obtained',
        'nr_total',
        'nr_report_level',
        'nr_level',
        'nr_percent',
        'spatial_obtained',
        'spatial_total',
        'spatial_report_level',
        'spatial_level',
        'spatial_percent',
        'three_d_obtained',
        'three_d_total',
        'three_d_report_level',
        'three_d_level',
        'three_d_percent',
        'self_awareness',
        'self_confidence',
        'self_control',
        'empaty',
        'motivation',
        'social_competence',
        'self_awareness_percent',
        'self_confidence_percent',
        'self_control_percent',
        'empaty_percent',
        'motivation_percent',
        'social_competence_percent',
        'ei_total',
        'self_awareness_level',
        'self_confidence_level',
        'self_control_level',
        'empathy_level',
        'motivation_level',
        'social_competence_level',
        'ei_level',
        'As',
        'Bs',
        'Cs',
        'Ds',
        'Es',
        'Fs',
        'Gs',
        'Hs',
        'Is',
        'Js',
        'Ks',
        'A',
        'B',
        'C',
        'D',
        'E',
        'F',
        'G',
        'H',
        'I',
        'J',
        'K',
        'EES',
        'IES',
        'SES',
        'NES',
        'TES',
        'FES',
        'JES',
        'PES',
        'EI',
        'SN',
        'TF',
        'JP',
        'Personality_Report_Type',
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
