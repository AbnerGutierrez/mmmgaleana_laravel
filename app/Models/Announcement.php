<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Announcement extends Model
{
    use SoftDeletes;

    protected $fillable = ['title', 'body', 'image_path', 'image_alt', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
