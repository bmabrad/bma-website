<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EarlyAccessSubscriber extends Model
{
    protected $fillable = ['email', 'ip_address'];
}
