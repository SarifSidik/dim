<?php

namespace App\Models\Projects;

use App\Models\Categories\Category;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'description',
        'client',
        'image',
        'category_id'
    ];

    public function Category()
    {
        return $this->belongsTo(Category::class);
    }
}
