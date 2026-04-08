<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memproses Pembayaran – BeatHive</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { min-height: 100vh; display: flex; align-items: center; justify-content: center; background: #f8f9fa; }
        .card { max-width: 480px; width: 100%; border: none; border-radius: 16px; box-shadow: 0 4px 24px rgba(0,0,0,.08); }
        .icon-box { width: 72px; height: 72px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; font-size: 2rem; }
    </style>
</head>
<body>
<div class="card p-4 text-center">
    <div class="icon-box bg-warning bg-opacity-10 text-warning">
        <i class="fas fa-clock"></i>
    </div>
    <h4 class="mb-2">Pembayaran Sedang Diproses</h4>

    @if($order)
        <p class="text-muted mb-1">Order ID: <strong>{{ $order->order_id }}</strong></p>
        <p class="text-muted mb-4">
            Status pembayaran akan dikonfirmasi otomatis oleh sistem.<br>
            Anda akan mendapat notifikasi via email setelah pembayaran berhasil diverifikasi.
        </p>

        <div class="alert alert-info text-start py-2 mb-3" style="font-size: 0.875rem;">
            <i class="fas fa-info-circle me-1"></i>
            Jika menggunakan transfer bank atau QRIS, proses verifikasi bisa memakan waktu hingga beberapa menit.
        </div>

        <div class="d-grid gap-2">
            <a href="{{ route('dashboard') }}" class="btn btn-primary">Ke Dashboard</a>
            <a href="{{ route('pricing.index') }}" class="btn btn-outline-secondary">Lihat Paket</a>
        </div>
    @else
        <p class="text-muted mb-4">Order tidak ditemukan. Silakan hubungi admin jika sudah melakukan pembayaran.</p>
        <a href="{{ route('dashboard') }}" class="btn btn-primary">Ke Dashboard</a>
    @endif
</div>
</body>
</html>
