@extends('layouts.sbadmin')
@section('content')
<div class="container-fluid">
    <h1 class="mt-4">Detail Materi Pembelajaran</h1>
    <div class="card mb-4">
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th>Guru</th>
                    <td>{{ $materi->guru }}</td>
                </tr>
                <tr>
                    <th>Mata Pelajaran</th>
                    <td>{{ $materi->mapel }}</td>
                </tr>
                <tr>
                    <th>Tanggal</th>
                    <td>{{ $materi->tanggal }}</td>
                </tr>
                <tr>
                    <th>Kelas</th>
                    <td>{{ $materi->kelas }}</td>
                </tr>
                <tr>
                    <th>Materi</th>
                    <td>{{ $materi->materi }}</td>
                </tr>
            </table>
            <a href="{{ route('materi.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
@endsection
