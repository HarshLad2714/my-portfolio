<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteProfile extends Model
{
    protected $fillable = [
        'name',
        'title',
        'email',
        'phone',
        'address',
        'summary',
        'photo_path',
    ];
}
