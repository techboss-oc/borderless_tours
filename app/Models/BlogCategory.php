<?php

namespace App\Models;

use App\Models\Concerns\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BlogCategory extends Model
{
    use Sluggable;

    protected $slugSource = 'name';
    protected $guarded = ['id'];

    public function posts(): HasMany
    {
        return $this->hasMany(BlogPost::class);
    }
}
