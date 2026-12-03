<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingSection extends Model
{
    protected $fillable = ['title', 'body', 'image_path', 'image_alt', 'sort_order'];
}
