<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $title = "Welcome to My Laravel App 🌸";
        return view('home', compact('title'));
    }

    public function about()
    {
        $info = "This is a simple Laravel MVC demo with beautiful styling.";
        return view('about', compact('info'));
    }

    public function features()
    {
        $features = [
            "Elegant syntax",
            "Blade templating",
            "Powerful routing",
            "Eloquent ORM",
            "Artisan CLI"
        ];
        return view('features', compact('features'));
    }

    public function team()
    {
        $team = [
            ["name" => "Raghad Shehada", "role" => "Software Engineer"],
            
        ];
        return view('team', compact('team'));
    }
}
