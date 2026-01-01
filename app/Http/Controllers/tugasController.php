<?php

namespace App\Http\Controllers;

use App\Models\Tugas;
use Illuminate\Http\Request;

class tugasController extends Controller
{
    public function index()
    {
        //mengambil data dari database pada table tugas
        $tugas = Tugas::all();

        //Mengirim data ke file view 'index_view'
        return view('tugas', compact('tugas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|unique:tugas,judul|min:5',
            'deskripsi' => 'nullable'
        ], [
            'judul.required' => 'Waduh sob, judulnya jangan dikosongin dong kan aneh nanti!',
            'judul.unique' => 'Wah, judul ini sudah dipakai, coba judul lain ya!',
        ]);

        \App\Models\tugas::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'status' => 0
        ]);

        return redirect('/data-tugas')->with('sukses', 'Datamu berhasil ditambahin sob');
    }

    public function edit($id)
    {
        $tugas = Tugas::findOrFail($id);

        return view('edit', compact('tugas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|unique:tugas,judul|min:5',
            'deskripsi' => 'nullable'
        ], [
            'judul.unique' => $request->judul . ' Judul ini sudah ada sob ganti yak'
        ]);

        $tugas = Tugas::find($id);
        $tugas->update([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect('/data-tugas')->with('sukses', 'Data berhasil di update ya sob');
    }

    public function showData()
    {
        $tugas = Tugas::all();
        return view('data', compact('tugas'));
    }

    public function destroy($id)
    {
        $tugas = \App\Models\tugas::findOrFail($id);
        $tugas->delete();

        return redirect('/data-tugas')->with('sukses', 'Data Berhasil nih dihapus');
    }
}
