<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    //
    protected $fillable = [
        'skills_id',
        'name',
        'image_path',
        'description',
        'project_url',
    ];
    function skill()
    {
        return $this->belongsTo(Skill::class, 'skills_id');
    }
}
