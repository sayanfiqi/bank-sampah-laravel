<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SampahController extends Controller
{
    public function index()
    {
        $sampahs = DB::table('sampahs')
            ->orderBy('id', 'desc')
            ->get();

        $totalData = DB::table('sampahs')->count();

        return view('sampah.index', compact('sampahs', 'totalData'));
    }

    public function create()
    {
        return view('sampah.create');
    }

    public function store(Request $request)
    {
        DB::table('sampahs')->insert([
            'nama_warga' => $request->nama_warga,
            'jenis_sampah' => $request->jenis_sampah,
            'berat' => $request->berat,
            'poin' => $request->poin,
            'tanggal_setor' => $request->tanggal_setor,
            'alamat' => $request->alamat,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect('/sampah')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $sampah = DB::table('sampahs')
            ->where('id', $id)
            ->first();

        return view('sampah.edit', compact('sampah'));
    }

    public function update(Request $request, $id)
    {
        DB::table('sampahs')
            ->where('id', $id)
            ->update([
                'nama_warga' => $request->nama_warga,
                'jenis_sampah' => $request->jenis_sampah,
                'berat' => $request->berat,
                'poin' => $request->poin,
                'tanggal_setor' => $request->tanggal_setor,
                'alamat' => $request->alamat,
                'updated_at' => now()
            ]);

        return redirect('/sampah')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        DB::table('sampahs')
            ->where('id', $id)
            ->delete();

        return redirect('/sampah')
            ->with('success', 'Data berhasil dihapus');
    }
}