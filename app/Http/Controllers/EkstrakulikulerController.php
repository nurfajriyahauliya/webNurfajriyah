<?php

namespace App\Http\Controllers;

use App\Models\eskul;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class EkstrakulikulerController extends Controller
{
    public function index() : View 
    {
        $eskul = eskul::all();
        return View(('ekstrakulikuler'), compact('eskul'));
    }
}
