<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use Illuminate\Http\Request;

class PaketController extends Controller
{
    public function index()
    {
        $pakets = Paket::all();
        return view('paket.index', compact('pakets'));
    }

    public function tambah()
    {
        return view('paket.tambah'); 
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'nama_paket' => 'required|string|max:255',
            'harga'      => 'required|numeric',
            'deskripsi'  => 'nullable|string',
        ]);

        Paket::create($request->all());

        return redirect('/paket')->with('success', 'Data paket berhasil ditambahkan!');
    }

    public function hapus($id)
    {
        $paket = Paket::findOrFail($id);
        $paket->delete();

        return redirect('/paket')->with('success', 'Data paket berhasil dihapus!');
    }
}
