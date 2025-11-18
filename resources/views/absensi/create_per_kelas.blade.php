@extends('layouts.sbadmin')
@section('content')
<div class="container-fluid">
    <h1 class="mt-4">Input Absensi Siswa Kelas {{ $kelas }} ({{ $tanggal }})</h1>
    <form action="{{ route('absensi.store') }}" method="POST">
        @csrf
        <input type="hidden" name="tanggal" value="{{ $tanggal }}">
        <input type="hidden" name="mapel" value="-">
        <input type="hidden" name="kelas" value="{{ $kelas }}">
        <div class="card mb-4">
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Nama Siswa</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($siswas as $siswa)
                        <tr>
                            <td>
                                {{ $siswa->nama }}
                                <input type="hidden" name="siswa_id[]" value="{{ $siswa->id }}">
                            </td>
                            <td>
                                <select name="status[]" class="form-control" required>
                                    <option value="hadir">Hadir</option>
                                    <option value="izin">Izin</option>
                                    <option value="sakit">Sakit</option>
                                    <option value="alpa">Alpa</option>
                                </select>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Absensi</button>
        <a href="{{ route('absensi.create') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
