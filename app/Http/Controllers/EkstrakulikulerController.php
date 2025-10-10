<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\eskul;

class EkstrakulikulerController extends Controller
{
    public function index()
    {
        $ekskuls = eskul::orderBy('created_at', 'desc')->get();
        return view('ekskul.index', compact('ekskuls'));
    }

    public function create()
    {
        return view('ekskul.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string|max:255'
            
        ]);

        $path = null;
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('ekskul', 'public');
        }

        eskul::create([
            'foto' => $path ? basename($path) : null,
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi
        ]);

        return redirect()->route('ekskul.index')->with('success', 'Ekstrakurikuler berhasil ditambahkan');
    }

    public function ekstrakurikuler()
    {
        $ekskuls = eskul::orderBy('created_at', 'desc')->get();
        return view('ekstrakurikuler', compact('ekskuls'));
    }
}