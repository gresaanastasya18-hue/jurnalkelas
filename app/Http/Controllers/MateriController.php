<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Materi;

class MateriController extends Controller
{
    public function index()
    {
        $materis = Materi::all();
        return view('materi.index', compact('materis'));
    }

    public function create()
    {
        return view('materi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'guru' => 'required',
            'mapel' => 'required',
            'tanggal' => 'required|date',
            'kelas' => 'required',
            'materi' => 'required',
        ]);
        Materi::create($request->all());
        return redirect()->route('materi.index')->with('success', 'Materi berhasil ditambahkan');
    }

    public function show($id)
    {
        $materi = Materi::findOrFail($id);
        return view('materi.show', compact('materi'));
    }

    public function edit($id)
    {
        $materi = Materi::findOrFail($id);
        return view('materi.edit', compact('materi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'guru' => 'required',
            'mapel' => 'required',
            'tanggal' => 'required|date',
            'kelas' => 'required',
            'materi' => 'required',
        ]);
        $materi = Materi::findOrFail($id);
        $materi->update($request->all());
        return redirect()->route('materi.index')->with('success', 'Materi berhasil diupdate');
    }

    public function destroy($id)
    {
        $materi = Materi::findOrFail($id);
        $materi->delete();
        return redirect()->route('materi.index')->with('success', 'Materi berhasil dihapus');
    }
}
