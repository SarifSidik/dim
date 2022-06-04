<?php

namespace App\Models\Profiles;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'visi',
        'misi',
        'moto',
        'description',
        'legality',
        'strukture'
    ];
}
