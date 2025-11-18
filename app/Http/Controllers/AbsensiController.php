<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Absensi;
use App\Models\Siswa;

class AbsensiController extends Controller
{
    public function index()
    {
        $absensis = Absensi::with('siswa')->get();
        return view('absensi.index', compact('absensis'));
    }

    public function create()
    {
        // Ambil daftar kelas unik dari siswa
        $kelasList = Siswa::select('kelas')->distinct()->pluck('kelas');
        return view('absensi.create', compact('kelasList'));
    }

    public function postKelas(Request $request)
    {
        $request->validate([
            'kelas' => 'required',
            'tanggal' => 'required|date',
        ]);
        $siswas = Siswa::where('kelas', $request->kelas)->get();
        $kelas = $request->kelas;
        $tanggal = $request->tanggal;
        return view('absensi.create_per_kelas', compact('siswas', 'kelas', 'tanggal'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|array',
            'status' => 'required|array',
            'tanggal' => 'required|date',
        ]);
        foreach ($request->siswa_id as $i => $siswaId) {
            Absensi::create([
                'siswa_id' => $siswaId,
                'mapel' => $request->mapel ?? '-',
                'tanggal' => $request->tanggal,
                'status' => $request->status[$i],
            ]);
        }
        return redirect()->route('absensi.index')->with('success', 'Absensi berhasil ditambahkan');
    }

    public function show($id)
    {
        $absensi = Absensi::with('siswa')->findOrFail($id);
        return view('absensi.show', compact('absensi'));
    }

    public function edit($id)
    {
        $absensi = Absensi::findOrFail($id);
        $siswas = Siswa::all();
        return view('absensi.edit', compact('absensi', 'siswas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'siswa_id' => 'required',
            'mapel' => 'required',
            'tanggal' => 'required|date',
            'status' => 'required',
        ]);
        $absensi = Absensi::findOrFail($id);
        $absensi->update($request->all());
        return redirect()->route('absensi.index')->with('success', 'Absensi berhasil diupdate');
    }

    public function destroy($id)
    {
        $absensi = Absensi::findOrFail($id);
        $absensi->delete();
        return redirect()->route('absensi.index')->with('success', 'Absensi berhasil dihapus');
    }
}
