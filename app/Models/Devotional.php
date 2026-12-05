<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Devotional extends Model
{
    use SoftDeletes;

    protected $fillable = ['title', 'main_book', 'image_path', 'image_alt', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
