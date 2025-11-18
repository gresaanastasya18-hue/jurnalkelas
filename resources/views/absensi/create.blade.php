@extends('layouts.sbadmin')
@section('content')
<div class="container-fluid">
    <h1 class="mt-4">Input Absensi Siswa Per Kelas</h1>
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('absensi.createPerKelas') }}" method="POST">
                @csrf
                <div class="form-group mb-3">
                    <label>Kelas</label>
                    <select name="kelas" class="form-control" required>
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($kelasList as $kelas)
                            <option value="{{ $kelas }}">{{ $kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group mb-3">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary">Tampilkan Siswa</button>
            </form>
        </div>
    </div>
</div>
@endsection
