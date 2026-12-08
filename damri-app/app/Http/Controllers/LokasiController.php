<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LokasiController extends Controller
{
    public function create()
    {
        return view('master.lokasi.create');
    }

    public function store(Request $request)
    {
        // Validasi dan simpan data
        $validated = $request->validate([
            'area' => 'required|string',
            'nama_jalan' => 'required|string',
            'titik_lokasi' => 'required|string',
        ]);

        // Simpan ke database (contoh)
        // Lokasi::create($validated);

        return redirect()->route('lokasi.create')->with('success', 'Data lokasi berhasil disimpan!');
    }
}