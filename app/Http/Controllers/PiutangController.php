<?php

namespace App\Http\Controllers;

use App\Models\Piutang;
use Illuminate\Http\Request;

class PiutangController extends Controller
{
    // Menampilkan semua data
    public function index()
    {
        $semuaPiutang = Piutang::all();
        return view('piutang.index', compact('semuaPiutang'));
    }

    // Menyimpan data baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required',
            'jumlah' => 'required|numeric',
        ]);

        Piutang::create($request->all());
        return redirect()->route('piutang.index')->with('success', 'Catatan berhasil ditambahkan!');
    }

    
    public function update($id)
    {
        $piutang = Piutang::findOrFail($id);
        $piutang->update(['status' => 'Lunas']);
        return redirect()->back()->with('success', 'Status diperbarui!');
    }

    public function destroy($id)
    {
        $piutang = Piutang::findOrFail($id);
        $piutang->delete();
        return redirect()->back()->with('success', 'Data dihapus!');
    }
} 