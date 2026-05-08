<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Member - CokoPOS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --sidebar-bg: #1a2a1b; --primary: #2e7d32; --accent: #4caf50; }
        body { background-color: #f4f7f4; font-family: 'Plus Jakarta Sans', sans-serif; margin: 0; }
        
        .sidebar { 
            height: 100vh; background: var(--sidebar-bg); padding: 30px 20px; 
            position: fixed; width: 260px; color: white; z-index: 1000; 
        }
        .nav-link { color: rgba(255,255,255,0.6); padding: 12px 15px; border-radius: 12px; margin-bottom: 8px; text-decoration: none; display: block; }
        .nav-link.active { background: var(--accent); color: white; font-weight: bold; box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3); }
        
        .main-content { margin-left: 260px; padding: 40px; min-height: 100vh; }
        
        .rank-card {
            border: none; border-radius: 20px; padding: 20px; color: white;
            background: linear-gradient(135deg, #2e7d32, #43a047);
            box-shadow: 0 10px 20px rgba(46, 125, 50, 0.1);
        }
        
        .card-custom { border: none; border-radius: 24px; background: white; box-shadow: 0 10px 40px rgba(0,0,0,0.03); padding: 25px; }
        .table thead th { background: #f9fbf9; border: none; color: #888; font-size: 0.75rem; text-transform: uppercase; padding: 15px; }
        
        .avatar-circle {
            width: 45px; height: 45px; background: #e8f5e9; color: #2e7d32;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-weight: bold; font-size: 1.1rem;
        }

        .modal-content { border: none; border-radius: 28px; }
        .form-control { border-radius: 12px; padding: 12px; border: 1px solid #eee; background: #fafafa; }
        
        /* Style tambahan untuk Search Bar */
        .search-container {
            position: relative;
            max-width: 400px;
        }
        .search-container i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #aaa;
        }
        .search-container input {
            padding-left: 45px !important;
            border-radius: 15px !important;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="d-flex align-items-center mb-5 px-2">
        <h4 class="fw-bold m-0 text-white">Coko<span class="text-success">POS</span></h4>
    </div>
    <nav class="nav flex-column">
        <a class="nav-link" href="{{ route('dashboard') }}"><i class="fas fa-cash-register me-3"></i> Kasir</a>
        <a class="nav-link" href="{{ route('stok') }}"><i class="fas fa-boxes-stacked me-3"></i> Stok Barang</a>
        <a class="nav-link active" href="{{ route('member') }}"><i class="fas fa-user-group me-3"></i> Member</a>
        <a class="nav-link" href="{{ route('laporan') }}"><i class="fas fa-chart-pie me-3"></i> Laporan</a>
    </nav>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold m-0 text-dark">Data Member</h3>
            <p class="text-muted small">Kelola pelanggan setia dan pantau poin mereka.</p>
        </div>
        <button type="button" class="btn btn-success rounded-pill px-4 shadow" data-bs-toggle="modal" data-bs-target="#modalTambahMember">
            <i class="fas fa-user-plus me-2"></i> Member Baru
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 text-center">{{ session('success') }}</div>
    @endif
    
    <div class="row g-4 mb-5">
        @foreach($members->take(3) as $key => $m)
        <div class="col-md-4">
            <div class="rank-card d-flex align-items-center">
                <div class="me-3">
                    <h2 class="m-0 opacity-50">#{{ $key + 1 }}</h2>
                </div>
                <div>
                    <h6 class="m-0 fw-bold">{{ $m->name }}</h6>
                    <small>{{ $m->points }} Poin Terkumpul</small>
                </div>
                <div class="ms-auto">
                    <i class="fas fa-crown fa-2x opacity-25"></i>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div class="search-container w-100">
            <i class="fas fa-search"></i>
            <input type="text" id="memberSearchInput" class="form-control shadow-sm" placeholder="Cari nama " onkeyup="filterMemberTable()">
        </div>
    </div>

    <div class="card-custom">
        <div class="table-responsive">
            <table class="table align-middle" id="memberTable">
                <thead>
                    <tr>
                        <th width="80">Profil</th>
                        <th>Nama Pelanggan</th>
                        <th>No. Telepon</th>
                        <th class="text-center">Total Poin</th>
                        <th>Bergabung Pada</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($members as $m)
                    <tr class="member-item">
                        <td>
                            <div class="avatar-circle">
                                {{ strtoupper(substr($m->name, 0, 1)) }}
                            </div>
                        </td>
                        <td><div class="fw-bold text-dark member-name">{{ $m->name }}</div></td>
                        <td class="member-phone">{{ $m->phone }}</td>
                        <td class="text-center"><span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill fw-bold">{{ $m->points }} Poin</span></td>
                        <td class="text-muted">{{ $m->created_at->format('d M Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahMember" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('member.store') }}" method="POST" class="modal-content shadow-lg">
            @csrf
            <div class="modal-body p-4">
                <h5 class="fw-bold mb-4">Registrasi Member Baru</h5>
                <div class="mb-3">
                    <label class="small fw-bold text-muted mb-1">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Kevin Ramadhan" required>
                </div>
                <div class="mb-4">
                    <label class="small fw-bold text-muted mb-1">Nomor Telepon / WhatsApp</label>
                    <input type="text" name="phone" class="form-control" placeholder="0812xxxx" required>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-light w-50 py-3 rounded-pill fw-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success w-50 py-3 fw-bold rounded-pill shadow">DAFTARKAN</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    /**
     * Fungsi JavaScript untuk filter tabel member secara real-time
     */
    function filterMemberTable() {
        // Ambil input pencarian
        const input = document.getElementById('memberSearchInput');
        const filter = input.value.toLowerCase();
        const rows = document.getElementsByClassName('member-item');

        // Loop semua baris tabel
        for (let i = 0; i < rows.length; i++) {
            const name = rows[i].getElementsByClassName('member-name')[0].innerText.toLowerCase();
            const phone = rows[i].getElementsByClassName('member-phone')[0].innerText.toLowerCase();

            // Jika nama atau nomor telepon cocok dengan input, tampilkan barisnya
            if (name.includes(filter) || phone.includes(filter)) {
                rows[i].style.display = "";
            } else {
                rows[i].style.display = "none";
            }
        }
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>