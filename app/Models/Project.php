<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $casts = [
        'thumbnails' => 'array',
    ];

    protected $fillable = ['name', 'thumbnails', 'link', 'description'];
    public function technologies()
    {
        return $this->belongsToMany(Technology::class);
    }

}
