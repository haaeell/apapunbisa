<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'partner_id',
        'name',
        'slug',
        'category',
        'short_description',
        'description',
        'price_start_from',
        'is_featured',
        'is_active'
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($service) {
            if (empty($service->slug)) {
                $service->slug = Str::slug($service->name);
            }
        });
    }

    // Relasi ke Partner
    public function partner()
    {
        return $this->belongsTo(Partner::class);
    }

    // 1 Service punya banyak Package
    public function packages()
    {
        return $this->hasMany(Package::class);
    }

    // 1 Service punya banyak Portfolio
    public function portfolios()
    {
        return $this->hasMany(Portfolio::class);
    }
}
