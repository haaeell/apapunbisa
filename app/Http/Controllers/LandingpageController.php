<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Http\Request;
use App\Models\Portfolio;

class LandingpageController extends Controller
{
    public function index()
    {
        $settings = Setting::getAllSettings();
        $services = Service::where('is_active', true)->get();
        $portfolios = Portfolio::latest()->take(6)->get();

        return view('welcome', compact(
            'settings',
            'services',
            'portfolios'
        ));
    }
}
