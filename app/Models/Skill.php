<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    //
    protected $fillable = [
        'name',
        'description',
        'icon',
    ];
    function projects()
    {
        return $this->hasMany(Project::class, 'skills_id');
    }
}
