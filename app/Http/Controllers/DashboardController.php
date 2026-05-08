<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Member;
use App\Models\Sale;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class DashboardController extends Controller
{
    public function index()
    {
        date_default_timezone_set('Asia/Jakarta');

        $total_harian = Sale::whereDate('created_at', Carbon::today())->where('is_printed', false)->sum('total_price');
        $total_mingguan = Sale::whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->where('is_printed', false)->sum('total_price');
        $total_bulanan = Sale::whereMonth('created_at', Carbon::now()->month)->sum('total_price');
        $total_tahunan = Sale::whereYear('created_at', Carbon::now()->year)->sum('total_price');

        $labels = [];
        $data_grafik = [];
        for ($i = 1; $i <= 12; $i++) {
            $month = Carbon::create(Carbon::now()->year, $i, 1);
            $labels[] = $month->format('M');
            $data_grafik[] = Sale::whereYear('created_at', Carbon::now()->year)
                                 ->whereMonth('created_at', $i)
                                 ->sum('total_price');
        }

        $categories = Product::select('category')->distinct()->whereNotNull('category')->pluck('category');

        return view('dashboard', [
            'total_harian' => $total_harian,
            'total_mingguan' => $total_mingguan,
            'total_bulanan' => $total_bulanan,
            'total_tahunan' => $total_tahunan,
            'products' => Product::all(),
            'members' => Member::orderBy('points', 'desc')->get(),
            'categories' => $categories,
            'labels' => $labels,
            'data_grafik' => $data_grafik,
        ]);
    }

    public function storeSale(Request $request)
    {
        if (!$request->produk || !is_array($request->produk) || count($request->produk) == 0) {
            return redirect()->route('dashboard')->with('error', 'Keranjang masih kosong!');
        }

        DB::beginTransaction();
        try {
            foreach ($request->produk as $index => $productId) {
                if (empty($productId)) continue;
                $qty = $request->qty[$index];
                if ($qty <= 0) continue;

                $variant = isset($request->varian[$index]) ? $request->varian[$index] : null;
                
                // Ambil metode pembayaran (cash atau point)
                $paymentMethod = $request->payment_method ?? 'cash';

                // Menambahkan parameter paymentMethod ke proses transaksi
                $sale = Sale::processTransaction($productId, $qty, $request->member_id, $variant, $paymentMethod);

                if ($sale === 'insufficient_points') {
                    DB::rollBack();
                    return redirect()->route('dashboard')->with('error', 'Gagal! Poin member tidak mencukupi.');
                }

                if (!$sale) {
                    DB::rollBack();
                    return redirect()->route('dashboard')->with('error', 'Gagal! Stok salah satu produk tidak mencukupi.');
                }
            }
            DB::commit();
            return redirect()->route('dashboard')->with('success', 'Transaksi Berhasil!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('dashboard')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category' => 'required|string', 
            'stock' => 'required|numeric',
            'price' => 'required|numeric',
            'image' => 'nullable|image|max:10240'
        ]);

        $imagePath = $request->hasFile('image') ? $request->file('image')->store('products', 'public') : null;

        Product::create([
            'name' => $request->name, 
            'category' => $request->category, 
            'stock' => $request->stock, 
            'price' => $request->price, 
            'image' => $imagePath
        ]);

        return redirect()->route('stok')->with('success', 'Barang berhasil ditambah!');
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        $request->validate([
            'name' => 'required',
            'category' => 'required|string', 
            'stock' => 'required|numeric',
            'price' => 'required|numeric',
            'image' => 'nullable|image|max:10240'
        ]);

        $data = $request->only(['name', 'category', 'stock', 'price']);

        if ($request->hasFile('image')) {
            if ($product->image) Storage::disk('public')->delete($product->image);
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);
        return redirect()->route('stok')->with('success', 'Data produk diperbarui!');
    }

    public function destroyProduct($id)
    {
        $product = Product::findOrFail($id);
        if ($product->image) Storage::disk('public')->delete($product->image);
        $product->delete();
        return redirect()->route('stok')->with('success', 'Barang dihapus!');
    }

    public function storeMember(Request $request)
    {
        Member::create(['name' => $request->name, 'phone' => $request->phone, 'points' => 0]);
        return redirect()->route('member')->with('success', 'Member terdaftar!');
    }

    public function stok() { return view('stok', ['products' => Product::all()]); }
    public function member() { return view('member', ['members' => Member::orderBy('points', 'desc')->get()]); }
    
    public function laporan(Request $request) {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $query = Sale::with(['product', 'member'])->orderBy('created_at', 'desc');
        if ($start_date && $end_date) {
            $query->whereBetween('created_at', [Carbon::parse($start_date)->startOfDay(), Carbon::parse($end_date)->endOfDay()]);
        } else {
            $query->where('is_printed', false)->whereDate('created_at', Carbon::today());
        }
        $sales = $query->get();
        return view('laporan', compact('sales', 'start_date', 'end_date'));
    }

    public function cetakLaporanHariIni(Request $request) {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $query = Sale::with(['product', 'member']);
        if ($start_date && $end_date) {
            $query->whereBetween('created_at', [Carbon::parse($start_date)->startOfDay(), Carbon::parse($end_date)->endOfDay()]);
            $filename = "Laporan-Periode-$start_date-sd-$end_date.pdf";
        } else {
            $query->where('is_printed', false)->whereDate('created_at', Carbon::today());
            $filename = "Laporan-Tutup-Buku-" . date('d-m-Y') . ".pdf";
        }
        $sales = $query->get();
        if ($sales->isEmpty()) return back()->with('error', 'Tidak ada data.');
        $pdf = Pdf::loadView('laporan_pdf', compact('sales'));
        if (!$start_date) Sale::whereIn('id', $sales->pluck('id'))->update(['is_printed' => true]);
        return $pdf->download($filename);
    }
}