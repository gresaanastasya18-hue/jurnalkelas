@extends('layouts.sbadmin')
@section('content')
<div class="container-fluid">
    <h1 class="mt-4">Data Materi Pembelajaran</h1>
    <a href="{{ route('materi.create') }}" class="btn btn-primary mb-3">Tambah Materi</a>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="card mb-4">
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Guru</th>
                        <th>Mata Pelajaran</th>
                        <th>Tanggal</th>
                        <th>Kelas</th>
                        <th>Materi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($materis as $materi)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $materi->guru }}</td>
                        <td>{{ $materi->mapel }}</td>
                        <td>{{ $materi->tanggal }}</td>
                        <td>{{ $materi->kelas }}</td>
                        <td>{{ $materi->materi }}</td>
                        <td>
                            <a href="{{ route('materi.show', $materi->id) }}" class="btn btn-info btn-sm">Detail</a>
                            <a href="{{ route('materi.edit', $materi->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('materi.destroy', $materi->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
