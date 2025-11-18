@extends('layouts.sbadmin')
@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Selamat Datang di Jurnal Kelas</h6>
                </div>
                <div class="card-body">
                    <p class="lead">Sistem manajemen jurnal kelas untuk mengelola data siswa, absensi, dan materi pembelajaran.</p>
                    <p>Silakan pilih menu di bawah ini untuk melanjutkan:</p>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('siswa.index') }}" class="btn btn-primary btn-block">
                                <i class="fas fa-users"></i> Data Siswa
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('absensi.index') }}" class="btn btn-success btn-block">
                                <i class="fas fa-calendar-check"></i> Absensi Siswa
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="{{ route('materi.index') }}" class="btn btn-info btn-block">
                                <i class="fas fa-book"></i> Materi Pembelajaran
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
