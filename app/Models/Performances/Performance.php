<?php

namespace App\Models\Performances;

use Illuminate\Database\Eloquent\Model;

class Performance extends Model
{
    protected $fillable = [
        'title',
        'description',
        'list',
        'image'
    ];
}
