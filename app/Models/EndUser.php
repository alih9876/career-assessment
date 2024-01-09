<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EndUser extends Model
{
    use HasFactory;


    protected $table = 'end_users';
    protected $fillable = [
        'name',
        'user_name',
        'father_name',
        'age',
        'gender',
        'grade',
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


}
