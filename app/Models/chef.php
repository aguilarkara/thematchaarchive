<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chef extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'chef_name',
        'chef_age',
        'chef_experience',
        'chef_specialty',
        'bio',
    ];
}
