<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Barang - CokoPOS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --sidebar-bg: #1a2a1b; --accent-green: #4caf50; }
        body { background-color: #f4f7f4; font-family: 'Plus Jakarta Sans', sans-serif; margin: 0; }
        .sidebar { height: 100vh; background: var(--sidebar-bg); padding: 30px 20px; position: fixed; width: 260px; color: white; z-index: 1000; }
        .nav-link { color: rgba(255,255,255,0.6); padding: 12px 15px; border-radius: 12px; margin-bottom: 8px; text-decoration: none; display: block; }
        .nav-link.active { background: var(--accent-green); color: white; font-weight: bold; }
        .main-content { margin-left: 260px; padding: 40px; min-height: 100vh; }
        .card-custom { border: none; border-radius: 24px; background: white; box-shadow: 0 10px 40px rgba(0,0,0,0.03); padding: 25px; }
        .img-item { width: 55px; height: 55px; object-fit: cover; border-radius: 14px; border: 1px solid #eee; }
        .modal-content { border: none; border-radius: 28px; }
        .form-control, .form-select { border-radius: 12px; padding: 12px; border: 1px solid #eee; background: #fafafa; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="px-2 mb-5">
        <h4 class="fw-bold text-white">Coko<span class="text-success">POS</span></h4>
    </div>
    <nav class="nav flex-column">
        <a class="nav-link" href="{{ route('dashboard') }}"><i class="fas fa-cash-register me-3"></i> Kasir</a>
        <a class="nav-link active" href="{{ route('stok') }}"><i class="fas fa-boxes-stacked me-3"></i> Stok Barang</a>
        <a class="nav-link" href="{{ route('member') }}"><i class="fas fa-user-group me-3"></i> Member</a>
        <a class="nav-link" href="{{ route('laporan') }}"><i class="fas fa-chart-pie me-3"></i> Laporan</a>
    </nav>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0 text-dark">Manajemen Inventaris</h3>
        <button type="button" class="btn btn-success rounded-pill px-4 shadow" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fas fa-plus-circle me-2"></i> Tambah Produk
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 text-center">{{ session('success') }}</div>
    @endif

    <div class="card-custom">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Visual</th>
                        <th>Informasi Produk</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Harga</th>
                        <th class="text-center">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $p)
                    <tr>
                        <td><img src="{{ $p->image ? asset('storage/'.$p->image) : 'https://via.placeholder.com/50' }}" class="img-item"></td>
                        <td class="fw-bold text-capitalize">{{ $p->name }}</td>
                        <td><span class="badge bg-secondary rounded-pill px-3 py-2">{{ $p->category }}</span></td>
                        <td><span class="badge bg-light text-success border px-3 py-2 rounded-pill fw-bold">{{ $p->stock }} Pcs</span></td>
                        <td class="fw-bold text-dark">Rp {{ number_format($p->price) }}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-outline-info rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $p->id }}">Edit</button>
                            <form action="{{ route('product.destroy', $p->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Hapus produk ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>

                    <div class="modal fade" id="modalEdit{{ $p->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content shadow-lg">
                                <form action="{{ route('product.update', $p->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf @method('PUT')
                                    <div class="modal-header border-0 pb-0">
                                        <h5 class="fw-bold">Edit {{ $p->name }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body p-4 text-start">
                                        <div class="mb-3">
                                            <label class="small fw-bold text-muted mb-1">Nama Produk</label>
                                            <input type="text" name="name" class="form-control" value="{{ $p->name }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="small fw-bold text-muted mb-1">Kategori</label>
                                            <select name="category" class="form-select" required>
                                                <option value="Coffe" {{ $p->category == 'Coffe' ? 'selected' : '' }}>Coffe</option>
                                                <option value="Non Coffe" {{ $p->category == 'Non Coffe' ? 'selected' : '' }}>Non Coffe</option>
                                                <option value="Choclate" {{ $p->category == 'Choclate' ? 'selected' : '' }}>Choclate</option>
                                                <option value="Makanan" {{ $p->category == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                                                <option value="Dessert" {{ $p->category == 'Dessert' ? 'selected' : '' }}>Dessert</option>
                                            </select>
                                        </div>
                                        <div class="row g-3 mb-3">
                                            <div class="col-6"><label class="small fw-bold text-muted mb-1">Stok</label><input type="number" name="stock" class="form-control" value="{{ $p->stock }}" required></div>
                                            <div class="col-6"><label class="small fw-bold text-muted mb-1">Harga</label><input type="number" name="price" class="form-control" value="{{ $p->price }}" required></div>
                                        </div>
                                        <div class="mb-4"><label class="small fw-bold text-muted mb-1">Ganti Foto</label><input type="file" name="image" class="form-control" accept="image/*"></div>
                                        <button type="submit" class="btn btn-success w-100 py-3 fw-bold rounded-pill shadow">SIMPAN PERUBAHAN</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold">Tambah Produk Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 text-start">
                    <div class="mb-3"><label class="small fw-bold text-muted mb-1">Nama Produk</label><input type="text" name="name" class="form-control" required></div>
                    <div class="mb-3">
                        <label class="small fw-bold text-muted mb-1">Kategori</label>
                        <select name="category" class="form-select" required>
                            <option value="" disabled selected>-- Pilih Kategori --</option>
                            <option value="Coffe">Coffe</option>
                            <option value="Non Coffe">Non Coffe</option>
                            <option value="Choclate">Choclate</option>
                            <option value="Makanan">Makanan</option>
                            <option value="Dessert">Dessert</option>
                        </select>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6"><label class="small fw-bold text-muted mb-1">Stok</label><input type="number" name="stock" class="form-control" required></div>
                        <div class="col-6"><label class="small fw-bold text-muted mb-1">Harga</label><input type="number" name="price" class="form-control" required></div>
                    </div>
                    <div class="mb-4"><label class="small fw-bold text-muted mb-1">Upload Foto</label><input type="file" name="image" class="form-control" accept="image/*"></div>
                    <button type="submit" class="btn btn-success w-100 py-3 fw-bold rounded-pill shadow">SIMPAN PRODUK</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>