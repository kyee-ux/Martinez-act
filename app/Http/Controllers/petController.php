<?php

namespace App\Http\Controllers;

use App\Models\Shelter;
use App\Models\Pets;
use App\Models\Adopter;

class petController extends Controller
{
    public function shelters()
    {
        $shelters = Shelter::with('pets')->get();
        return view('shelters', compact('shelters'));
    }

    public function pets()
    {
        $pets = Pets::with(['shelter', 'adopter'])->get();
        return view('pets', compact('pets'));
    }

    public function adopters()
    {
        $adopters = Adopter::with('pets')->get();
        return view('adopters', compact('adopters'));
    }
}
