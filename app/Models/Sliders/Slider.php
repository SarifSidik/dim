<?php

namespace App\Models\Sliders;

use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image'
    ];
}
