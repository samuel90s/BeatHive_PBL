@extends('layouts.app')

@section('title', 'Verifikasi Email')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 60vh;">
    <div class="card" style="max-width: 480px; width: 100%;">
        <div class="card-body p-4 text-center">
            <div class="mb-3">
                <i class="bi bi-envelope-check" style="font-size: 3rem; color: var(--bs-primary);"></i>
            </div>
            <h4 class="mb-2">Verifikasi Email Anda</h4>
            <p class="text-muted mb-4">
                Kami sudah mengirim link verifikasi ke <strong>{{ Auth::user()->email }}</strong>.
                Silakan cek inbox atau folder spam Anda.
            </p>

            @if (session('status') == 'verification-link-sent')
                <div class="alert alert-success py-2">Link verifikasi berhasil dikirim ulang.</div>
            @endif

            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn btn-primary w-100 mb-2">
                    Kirim Ulang Email Verifikasi
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf
                <button type="submit" class="btn btn-link text-muted">Keluar</button>
            </form>
        </div>
    </div>
</div>
@endsection
