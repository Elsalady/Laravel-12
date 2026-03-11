<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        // Ambil data pertama dari database
        $profile = Profile::first(); 
        return view('welcome', compact('profile'));
    }

    public function about()
    {
        $profile = Profile::first();
        return view('about', compact('profile'));
    }

    public function contact()
    {
        $profile = Profile::first();
        return view('contact', compact('profile'));
    }
}