<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use Illuminate\Http\Request;

class PaketController extends Controller
{
    public function index()
    {
        $pakets = Paket::all();
        return view('index', compact('pakets'));

        $pakets = Paket::orderBy('id_paket', 'desc')->get();

        $totalPaket = Paket::count();
        $paketDiproses = Paket::where('status', 'Diproses')->count();

        return view('paket.index', compact('pakets', 'totalPaket', 'paketDiproses'));
    }

    public function tambah()
    {
        return view('tambah'); 
    }

    public function simpan(Request $request)
    {
        $request->validate([
        'kode_resi'     => 'required|max:20|unique:tb_paket,kode_resi',
        'nama_pengirim' => 'required|max:100',
        'tujuan_kota'   => 'required|max:100',
        'berat_kg'      => 'required|integer|min:1',
        'tanggal_kirim' => 'required|date',
        'status'        => 'required|in:Diproses,Terkirim',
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

