<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'stack',
        'category',
        'description',
        'url',
        'sort_order',
    ];
}
