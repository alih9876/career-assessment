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
        'type',
        'accepted_percentage',
        'created_at',
        'updated_at'
    ];

    public function quiz_questions()
    {
        return $this->hasMany(QuizQuestion::class,'quiz_id');
    }

    public function quiz_credits()
    {
        return $this->hasMany(QuizCredit::class,'quiz_id');
    }
}
