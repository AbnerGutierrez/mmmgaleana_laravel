<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChurchProfile extends Model
{
    protected $fillable = ['name', 'introduction', 'motto', 'address', 'phone', 'email', 'maps_url', 'facebook_url', 'instagram_url'];
}
