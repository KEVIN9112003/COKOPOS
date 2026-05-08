<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan - CokoPOS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --sidebar-bg: #1a2a1b; --accent: #4caf50; }
        body { background-color: #f4f7f4; font-family: 'Plus Jakarta Sans', sans-serif; margin: 0; }
        .sidebar { height: 100vh; background: var(--sidebar-bg); padding: 30px 20px; position: fixed; width: 250px; color: white; z-index: 1000; }
        .nav-link { color: rgba(255,255,255,0.6); padding: 12px 15px; border-radius: 12px; margin-bottom: 5px; text-decoration: none; display: block; }
        .nav-link.active { background: var(--accent); color: white; font-weight: bold; }
        .main-content { margin-left: 250px; padding: 40px; min-height: 100vh; }
        .card-custom { border: none; border-radius: 24px; background: white; box-shadow: 0 10px 40px rgba(0,0,0,0.03); padding: 25px; }
        .filter-box { background: white; border-radius: 20px; padding: 20px; margin-bottom: 25px; box-shadow: 0 5px 20px rgba(0,0,0,0.02); }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="px-2 mb-5">
        <h4 class="fw-bold text-white">Coko<span class="text-success">POS</span></h4>
    </div>
    <nav class="nav flex-column">
        <a class="nav-link" href="{{ route('dashboard') }}"><i class="fas fa-cash-register me-3"></i> Kasir</a>
        <a class="nav-link" href="{{ route('stok') }}"><i class="fas fa-boxes-stacked me-3"></i> Stok Barang</a>
        <a class="nav-link" href="{{ route('member') }}"><i class="fas fa-user-group me-3"></i> Member</a>
        <a class="nav-link active" href="{{ route('laporan') }}"><i class="fas fa-chart-pie me-3"></i> Laporan</a>
    </nav>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0 text-dark">Laporan Penjualan</h3>
        <div>
            <a href="{{ route('laporan.cetak', ['start_date' => $start_date, 'end_date' => $end_date]) }}" class="btn btn-danger rounded-pill px-4 shadow">
                <i class="fas fa-file-pdf me-2"></i> {{ $start_date ? 'Cetak Periode' : 'Cetak & Tutup Buku' }}
            </a>
        </div>
    </div>

    <div class="filter-box">
        <form action="{{ route('laporan') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="small fw-bold text-muted mb-2">Tanggal Mulai</label>
                <input type="date" name="start_date" class="form-control border-0 bg-light" value="{{ $start_date }}">
            </div>
            <div class="col-md-4">
                <label class="small fw-bold text-muted mb-2">Tanggal Akhir</label>
                <input type="date" name="end_date" class="form-control border-0 bg-light" value="{{ $end_date }}">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-success rounded-pill w-100 fw-bold">Filter Data</button>
                <a href="{{ route('laporan') }}" class="btn btn-light rounded-pill w-100 fw-bold">Reset</a>
            </div>
        </form>
    </div>

    @if(session('error'))
        <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4">{{ session('error') }}</div>
    @endif

    <div class="card-custom">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Waktu</th>
                        <th>Produk</th>
                        <th class="text-center">Qty</th>
                        <th>Total</th>
                        <th class="pe-4">Member</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $s)
                    <tr>
                        <td class="ps-4">{{ $s->created_at->format('d/m/Y H:i') }}</td>
                        <td class="fw-bold">{{ $s->product->name }}</td>
                        <td class="text-center">{{ $s->qty }}</td>
                        <td class="fw-bold text-success">Rp {{ number_format($s->total_price) }}</td>
                        <td class="pe-4">{{ $s->member->name ?? 'Umum' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">Tidak ada data transaksi ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>