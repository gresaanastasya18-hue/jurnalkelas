@extends('layouts.sbadmin')
@section('content')
<div class="container-fluid">
    <h1 class="mt-4">Edit Materi Pembelajaran</h1>
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('materi.update', $materi->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Guru</label>
                    <input type="text" name="guru" class="form-control" value="{{ $materi->guru }}" required>
                </div>
                <div class="form-group">
                    <label>Mata Pelajaran</label>
                    <input type="text" name="mapel" class="form-control" value="{{ $materi->mapel }}" required>
                </div>
                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" value="{{ $materi->tanggal }}" required>
                </div>
                <div class="form-group">
                    <label>Kelas</label>
                    <input type="text" name="kelas" class="form-control" value="{{ $materi->kelas }}" required>
                </div>
                <div class="form-group">
                    <label>Materi</label>
                    <textarea name="materi" class="form-control" required>{{ $materi->materi }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('materi.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection
