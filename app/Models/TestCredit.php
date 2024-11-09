<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestCredit extends Model
{
    use HasFactory;
    protected $table = 'test_credits';
    protected $fillable = [
        'test_id',
        'credit_id',
        'used',
        'free',
        'completed',
        'finished',
        'created_at',
        'updated_at'
    ];


    public function test()
    {
        return $this->belongsTo(Quiz::class, 'test_id');
    }


    public function credit()
    {
        return $this->belongsTo(QuizCredit::class, 'credit_id');
    }

}


