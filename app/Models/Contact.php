<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    public $timestamps = true;

    protected $fillable = ['name', 'email', 'phone', 'subject', 'message'];
}
