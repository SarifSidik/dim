<?php

namespace App\Models\Categories;

use App\Models\Projects\Project;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image'
    ];

    public function Projects()
    {
        return $this->hasMany(Project::class)->orderBy('id', 'desc');
    }
}
