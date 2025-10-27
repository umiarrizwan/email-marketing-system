<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recipient extends Model
{
    use HasFactory;

    // Add fillable properties for mass assignment
    protected $fillable = [
        'name',
        'email',
    ];
}
