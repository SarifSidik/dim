<?php

namespace App\Models\Clients;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'image',
        'name',
        'company',
        'said'
    ];
}
