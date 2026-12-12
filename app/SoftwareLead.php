<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SoftwareLead extends Model
{
    protected $fillable = ['name', 'phone', 'software', 'ip', 'user_agent'];
}