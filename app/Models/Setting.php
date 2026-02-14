<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'whatsapp_number',
        'company_email',
        'company_address',
        'hero_title',
        'hero_subtitle'
    ];

    // Helper static
    public static function getSetting()
    {
        return self::first();
    }
}
