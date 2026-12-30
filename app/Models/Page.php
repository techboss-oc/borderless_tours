<?php

namespace App\Models;

use App\Models\Concerns\Sluggable;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use Sluggable;

    protected $guarded = ['id'];
    protected $casts = ['is_published' => 'boolean'];
}
