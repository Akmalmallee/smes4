@extends('backend.v_layout.app')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">{{ $judul ?? 'Dashboard' }}</h3>
        </div>
        <div class="card-body">
            
            {{-- Menggunakan @auth agar tidak crash jika user belum login --}}
            @auth
                <div class="alert alert-info">
                    Selamat Datang kembali, <b>{{ Auth::user()->nama }}</b>!
                </div>
                <p>Anda telah berhasil masuk ke sistem.</p>
            @else
                <div class="alert alert-warning">
                    Anda belum login. Silakan <a href="{{ route('backend.login') }}">Login di sini</a>.
                </div>
            @endauth
            
        </div>
    </div>
</div>
@endsection