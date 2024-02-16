<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionOption extends Model
{
    use HasFactory;
    protected $table = 'question_options';

    protected $fillable = [
        'question_id',
        'label',
        'type',
        'value',
        'value_ur',
        'is_correct',
        'created_at',
        'updated_at'
    ];


    public function test_submissions()
    {
        return $this->hasMany(TestSubmission::class,'option_id');
    }

}
