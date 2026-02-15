<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Partner extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'photo',
        'profession',
        'bio',
        'years_experience',
        'is_featured',
        'is_active'
    ];

    public function service()
    {
        return $this->hasOne(Service::class);
    }
}
