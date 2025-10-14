<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    public function index(): View
    {
        $galeri = Galeri::latest()->paginate(5);

        return view('image.index', compact('galeris'));
    
    }
}
