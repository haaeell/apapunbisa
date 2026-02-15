<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Service extends Model
{
    protected $fillable = [
        'category_id',
        'partner_id',
        'name',
        'slug',
        'short_description',
        'description',
        'thumbnail',
        'order',
        'is_active'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function partner()
    {
        return $this->belongsTo(Partner::class);
    }

    public function packages()
    {
        return $this->hasMany(ServicePackage::class);
    }

    public function portfolios()
    {
        return $this->hasMany(Portfolio::class);
    }
}
