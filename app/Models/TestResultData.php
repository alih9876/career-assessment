<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestResultData extends Model
{
    use HasFactory;
    protected $table = 'test_result_data';
    protected $fillable = [
        'test_id',
        'content_name',
        'content_data',
        'created_at',
        'updated_at'
    ];

    public function test()
    {
        return $this->belongsTo(Quiz::class, 'test_id');
    }
}
