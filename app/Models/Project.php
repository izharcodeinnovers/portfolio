<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = ['title','role','description','results','technologies','emoji','order'];

    protected $casts = [
        'technologies' => 'array',
    ];

    public function getTechListAttribute()
    {
        return $this->technologies ?? [];
    }
}
