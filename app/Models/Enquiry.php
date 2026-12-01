<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    protected $fillable = [
        'name',
        'email',
        'company',
        'phone',
        'interest',
        'message',
        'ip_address',
    ];
}
