<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

class EndUser extends Authenticatable
{
    use HasFactory,HasApiTokens;


    protected $table = 'end_users';
    protected $fillable = [
        'name',
        'user_name',
        'father_name',
        'age',
        'gender',
        // 'grade',
        'city_id',
        'institute',
        'phone',
        'city',
        'is_paid',
        'email',
        'email_verified_at',
        'password',
        'remember_token',
        'created_at',
        'updated_at',
    ];

    public function city()
    {
        return $this->belongsTo(City::class,'city_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class,'user_id');
    }

    public function test_attempts()
    {
        return $this->hasMany(TestAttempt::class,'user_id');
    }

    public function test_submissions()
    {
        return $this->hasMany(TestSubmission::class,'user_id');
    }



    public function quiz_credits()
    {
        return $this->hasMany(QuizCredit::class,'user_id');
    }


    public function complete_attempts()
    {
        return $this->hasMany(CompleteAttempt::class,'user_id');
    }



}
