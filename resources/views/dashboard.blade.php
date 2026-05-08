<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CokoPOS - Modern POS System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    
    <style>
        :root { --primary: #2e7d32; --accent: #ffa000; --sidebar-bg: #1a2a1b; }
        body { background-color: #f0f4f1; font-family: 'Plus Jakarta Sans', sans-serif; overflow: hidden; }
        .sidebar { height: 100vh; background: var(--sidebar-bg); padding: 30px 20px; position: fixed; width: 260px; color: white; z-index: 1000; }
        .nav-link { color: rgba(255,255,255,0.7); padding: 12px 15px; border-radius: 12px; margin-bottom: 8px; transition: 0.3s; text-decoration: none; display: block; }
        .nav-link:hover, .nav-link.active { background: rgba(255,255,255,0.1); color: white; border-left: 4px solid #4caf50; }
        .main-content { margin-left: 260px; height: 100vh; overflow-y: auto; padding: 30px; width: calc(100% - 640px); }
        .stat-card { border: none; border-radius: 20px; padding: 20px; color: white; box-shadow: 0 10px 20px rgba(0,0,0,0.05); transition: 0.3s; }
        .bg-grad-green { background: linear-gradient(135deg, #2ecc71, #27ae60); }
        .bg-grad-blue { background: linear-gradient(135deg, #3498db, #2980b9); }
        .bg-grad-yellow { background: linear-gradient(135deg, #f1c40f, #f39c12); }
        .bg-grad-purple { background: linear-gradient(135deg, #9b59b6, #8e44ad); }
        .product-card { background: white; border-radius: 20px; border: none; transition: 0.3s; cursor: pointer; overflow: hidden; height: 240px; position: relative; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .product-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
        .img-container { height: 120px; background: #eee; overflow: hidden; }
        .product-img { width: 100%; height: 100%; object-fit: cover; }
        .product-info { padding: 12px; }
        .price-tag { color: var(--primary); font-weight: 800; font-size: 1rem; }
        .stock-tag { position: absolute; top: 10px; right: 10px; background: rgba(0,0,0,0.7); color: white; padding: 4px 10px; border-radius: 10px; font-size: 0.7rem; z-index: 2; }
        .right-sidebar { width: 380px; height: 100vh; background: white; position: fixed; right: 0; top: 0; border-left: 1px solid #eee; padding: 25px; display: flex; flex-direction: column; z-index: 1000; }
        .btn-pay { background: #27ae60; color: white; border: none; padding: 15px; border-radius: 15px; font-weight: bold; width: 100%; font-size: 1.2rem; box-shadow: 0 5px 15px rgba(39, 174, 96, 0.3); }
        .btn-point { background: #ffa000; color: white; border: none; padding: 15px; border-radius: 15px; font-weight: bold; width: 100%; font-size: 1.1rem; box-shadow: 0 5px 15px rgba(255, 160, 0, 0.3); }
        .filter-btn { border-radius: 20px; padding: 6px 18px; font-size: 0.85rem; font-weight: 600; transition: 0.2s; }
        .filter-btn.active { background-color: var(--primary) !important; color: white !important; border-color: var(--primary) !important; }
        
        /* Custom Select2 Styling */
        .select2-container--default .select2-selection--single {
            border-radius: 12px; height: 45px; border: 1px solid #eee; background-color: #f8f9fa; display: flex; align-items: center;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="d-flex align-items-center mb-5 px-2">
        <i class="fas fa-rocket fa-2x text-success me-3"></i>
        <h3 class="fw-bold m-0 text-white">Coko<span class="text-success">POS</span></h3>
    </div>
    <nav class="nav flex-column">
        <a class="nav-link active" href="{{ route('dashboard') }}"><i class="fas fa-home me-3"></i> Kasir</a>
        <a class="nav-link" href="{{ route('stok') }}"><i class="fas fa-box-open me-3"></i> Stok Barang</a>
        <a class="nav-link" href="{{ route('member') }}"><i class="fas fa-user-friends me-3"></i> Member</a>
        <a class="nav-link" href="{{ route('laporan') }}"><i class="fas fa-file-invoice me-3"></i> Laporan</a>
    </nav>
</div>

<div class="main-content">
    <div class="row g-3 mb-4">
        <div class="col-3"><div class="stat-card bg-grad-green text-center"><small>Harian</small><h4 class="fw-bold m-0">Rp {{number_format($total_harian)}}</h4></div></div>
        <div class="col-3"><div class="stat-card bg-grad-blue text-center"><small>Mingguan</small><h4 class="fw-bold m-0">Rp {{number_format($total_mingguan)}}</h4></div></div>
        <div class="col-3"><div class="stat-card bg-grad-yellow text-center"><small>Bulanan</small><h4 class="fw-bold m-0">Rp {{number_format($total_bulanan)}}</h4></div></div>
        <div class="col-3"><div class="stat-card bg-grad-purple text-center"><small>Tahunan</small><h4 class="fw-bold m-0">Rp {{number_format($total_tahunan)}}</h4></div></div>
    </div>

    <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 20px;">
        <h6 class="fw-bold mb-3"><i class="fas fa-chart-line me-2 text-success"></i>Tren Penjualan {{ date('Y') }}</h6>
        <div style="height: 220px;"><canvas id="salesChart"></canvas></div>
    </div>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3 gap-3">
        <h5 class="fw-bold m-0">Katalog Produk</h5>
        
        <div class="input-group" style="max-width: 300px;">
            <span class="input-group-text bg-white border-end-0" style="border-radius: 15px 0 0 15px;"><i class="fas fa-search text-muted"></i></span>
            <input type="text" id="searchKatalog" class="form-control border-start-0 shadow-none" placeholder="Cari menu..." style="border-radius: 0 15px 15px 0;" onkeyup="filterKatalog()">
        </div>

        <div class="d-flex gap-2 overflow-auto pb-1">
            <button class="btn btn-sm btn-outline-success filter-btn active" onclick="filterKategori('all', this)">Semua</button>
            @foreach($categories as $cat)
                <button class="btn btn-sm btn-outline-success filter-btn" onclick="filterKategori('{{ $cat }}', this)">{{ $cat }}</button>
            @endforeach
        </div>
    </div>

    <div class="row row-cols-2 row-cols-md-4 g-3" id="product-container">
        @foreach($products as $p)
        <div class="col product-item" data-category="{{ $p->category }}" data-name="{{ strtolower($p->name) }}">
            <div class="product-card shadow-sm" onclick="cekProdukVarian('{{ $p->id }}', '{{ $p->name }}', '{{ $p->price }}', '{{ $p->category }}')">
                <span class="stock-tag">Stok: {{ $p->stock }}</span>
                <div class="img-container">
                    @if($p->image)
                        <img src="{{ asset('storage/' . $p->image) }}" class="product-img">
                    @else
                        <div class="d-flex align-items-center justify-content-center h-100 text-muted border-bottom"><i class="fas fa-image fa-2x"></i></div>
                    @endif
                </div>
                <div class="product-info text-center">
                    <small class="text-muted d-block mb-1" style="font-size: 0.65rem; text-transform: uppercase;">{{ $p->category }}</small>
                    <div class="fw-bold text-truncate mb-1 product-title" style="font-size: 0.85rem; color: #333;">{{ $p->name }}</div>
                    <div class="price-tag">Rp {{ number_format($p->price) }}</div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<div class="right-sidebar">
    <h5 class="fw-bold mb-4">Checkout</h5>
    <form action="{{ route('sale.store') }}" method="POST" id="checkout-form">
        @csrf
        <div class="mb-4">
            <label class="small fw-bold text-muted mb-2">Pilih Member</label>
            <select name="member_id" id="member_select" class="form-select select2-member" onchange="hitungTotal()">
                <option value="" data-points="0">Umum</option>
                @foreach($members as $m) 
                    <option value="{{ $m->id }}" data-points="{{ $m->points }}">{{ $m->name }} ({{ $m->points }} Poin)</option> 
                @endforeach
            </select>
            <div id="member-info" class="small mt-2 fw-bold text-success"></div>
        </div>

        <div id="keranjang-list" style="flex-grow: 1; overflow-y: auto; max-height: 50vh;" class="mb-3"></div>

        <div class="border-top pt-3 mt-auto">
            <div class="d-flex justify-content-between mb-3">
                <span class="text-muted fw-bold">Total</span>
                <h3 class="text-success fw-bold" id="total-bayar">Rp 0</h3>
            </div>
            
            <input type="hidden" name="payment_method" id="payment_method" value="cash">

            <div class="d-grid gap-2">
                <button type="submit" onclick="document.getElementById('payment_method').value='cash'" class="btn btn-pay">BAYAR TUNAI <i class="fas fa-money-bill-wave ms-2"></i></button>
                <button type="submit" id="btn-tukar-poin" onclick="document.getElementById('payment_method').value='point'" class="btn btn-point" style="display: none;">TUKAR POIN <i class="fas fa-star ms-2"></i></button>
            </div>
        </div>
    </form>
</div>

<div class="modal fade" id="modalVarian" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 25px;">
            <div class="modal-body p-4 text-center">
                <h5 class="fw-bold mb-4">Pilih Penyajian</h5>
                <input type="hidden" id="temp_id"><input type="hidden" id="temp_nama"><input type="hidden" id="temp_harga">
                <div class="d-grid gap-3">
                    <button class="btn btn-outline-primary py-3 rounded-4 fw-bold" onclick="pilihVarian('Ice')"><i class="fas fa-ice-cream me-2"></i> ICE (Dingin)</button>
                    <button class="btn btn-outline-danger py-3 rounded-4 fw-bold" onclick="pilihVarian('Hot')"><i class="fas fa-mug-hot me-2"></i> HOT (Panas)</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    let currentTotal = 0;

    $(document).ready(function() {
        // Inisialisasi Search Member (Select2)
        $('.select2-member').select2({
            placeholder: "Cari Nama Member...",
            allowClear: true,
            width: '100%'
        }).on('change', function() {
            hitungTotal(); // Pemicu hitung total saat member dipilih via Select2
        });
    });

    // Fitur Search Katalog Produk
    function filterKatalog() {
        const query = document.getElementById('searchKatalog').value.toLowerCase();
        const items = document.querySelectorAll('.product-item');
        
        items.forEach(item => {
            const name = item.getAttribute('data-name');
            if (name.includes(query)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    }

    function filterKategori(kat, btn) {
        document.querySelectorAll('.filter-btn').forEach(b => {
            b.classList.remove('active', 'btn-success');
            b.classList.add('btn-outline-success');
        });
        btn.classList.add('active', 'btn-success');
        btn.classList.remove('btn-outline-success');
        const items = document.querySelectorAll('.product-item');
        items.forEach(item => {
            const itemCat = item.getAttribute('data-category');
            if (kat === 'all' || itemCat === kat) item.style.display = 'block';
            else item.style.display = 'none';
        });
    }

    function cekProdukVarian(id, nama, harga, kategori) {
        const butuhVarian = ['Coffe', 'Non Coffe', 'Chocolate', 'Choclate'];
        if (butuhVarian.includes(kategori)) {
            document.getElementById('temp_id').value = id;
            document.getElementById('temp_nama').value = nama;
            document.getElementById('temp_harga').value = harga;
            new bootstrap.Modal(document.getElementById('modalVarian')).show();
        } else {
            tambahKeKeranjang(id, nama, harga, '');
        }
    }

    function pilihVarian(varian) {
        const id = document.getElementById('temp_id').value;
        const nama = document.getElementById('temp_nama').value + ' (' + varian + ')';
        const harga = document.getElementById('temp_harga').value;
        tambahKeKeranjang(id, nama, harga, varian);
        bootstrap.Modal.getInstance(document.getElementById('modalVarian')).hide();
    }

    function tambahKeKeranjang(id, nama, harga, varian) {
        const list = document.getElementById('keranjang-list');
        const uniqueKey = id + varian;
        const existing = document.querySelector(`.item-keranjang[data-unique="${uniqueKey}"]`);
        if (existing) {
            const inputQty = existing.querySelector('.qty-input');
            inputQty.value = parseInt(inputQty.value) + 1;
        } else {
            const item = document.createElement('div');
            item.className = 'item-keranjang bg-light p-3 rounded-4 mb-2';
            item.setAttribute('data-unique', uniqueKey);
            item.setAttribute('data-price', harga);
            item.innerHTML = `
                <div class="d-flex justify-content-between align-items-center">
                    <div style="max-width: 150px;">
                        <div class="fw-bold small text-truncate">${nama}</div>
                        <small class="text-success fw-bold">Rp ${parseInt(harga).toLocaleString()}</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <input type="number" name="qty[]" value="1" min="1" class="qty-input form-control form-control-sm text-center border-0 shadow-sm" style="width: 50px; border-radius: 8px;" onchange="hitungTotal()">
                        <input type="hidden" name="produk[]" value="${id}">
                        <input type="hidden" name="varian[]" value="${varian}">
                        <button type="button" class="btn btn-sm btn-danger rounded-circle shadow-sm" onclick="this.closest('.item-keranjang').remove(); hitungTotal();"><i class="fas fa-times" style="font-size: 0.7rem;"></i></button>
                    </div>
                </div>`;
            list.appendChild(item);
        }
        hitungTotal();
    }

    function hitungTotal() {
        let total = 0;
        document.querySelectorAll('.item-keranjang').forEach(item => {
            const qty = parseInt(item.querySelector('.qty-input').value) || 0;
            const price = parseInt(item.getAttribute('data-price')) || 0;
            total += qty * price;
        });
        currentTotal = total;
        document.getElementById('total-bayar').innerText = 'Rp ' + total.toLocaleString('id-ID');
        
        const select = document.getElementById('member_select');
        const selectedOption = select.options[select.selectedIndex];
        const points = parseInt($(selectedOption).data('points')) || 0;
        const infoDiv = document.getElementById('member-info');
        const btnPoin = document.getElementById('btn-tukar-poin');

        if (points > 0) {
            infoDiv.innerText = "Poin Tersedia: " + points.toLocaleString('id-ID');
            if (points >= (currentTotal / 1000) && currentTotal > 0) {
                btnPoin.style.display = 'block';
            } else {
                btnPoin.style.display = 'none';
            }
        } else {
            infoDiv.innerText = "";
            btnPoin.style.display = 'none';
        }
    }

    new Chart(document.getElementById('salesChart'), {
        type: 'line',
        data: { 
            labels: {!! json_encode($labels) !!}, 
            datasets: [{ 
                data: {!! json_encode($data_grafik) !!}, 
                borderColor: '#27ae60', 
                fill: true, 
                backgroundColor: 'rgba(39, 174, 96, 0.1)', 
                tension: 0.4,
                pointRadius: 4,
                pointBackgroundColor: '#27ae60'
            }] 
        },
        options: { maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true }, x: { grid: { display: false } } } }
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>