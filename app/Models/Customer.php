<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $table = 'customer';
    protected $primaryKey = 'customer_id';
    protected $fillable = [
        'name',
        'email',
        'gender',
        'address',
        'country',
        'state',
        'dob',
        'password',
        'status',
        'points',
    ];

    protected $casts = [
        'dob' => 'date',
        'status' => 'boolean',
        'points' => 'integer',
    ];

}
