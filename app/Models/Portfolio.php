<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Portfolio extends Model
{
    protected $fillable = [
        'service_id',
        'title',
        'description',
        'project_date',
        'is_featured'
    ];

    protected $casts = [
        'project_date' => 'date',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function images()
    {
        return $this->hasMany(PortfolioImage::class);
    }
}
