<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'site_title',
        'hero_subtitle',
        'email',
        'linkedin',
        'github',
        'twitter',
        'phone',
        'resume_url',
        'years_experience'
    ];
}
