@extends('layouts.sbadmin')
@section('content')
<div class="container-fluid">
    <h1 class="mt-4">Detail Absensi Siswa</h1>
    <div class="card mb-4">
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th>Nama Siswa</th>
                    <td>{{ $absensi->siswa->nama ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Mata Pelajaran</th>
                    <td>{{ $absensi->mapel }}</td>
                </tr>
                <tr>
                    <th>Tanggal</th>
                    <td>{{ $absensi->tanggal }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>{{ ucfirst($absensi->status) }}</td>
                </tr>
            </table>
            <a href="{{ route('absensi.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
@endsection
