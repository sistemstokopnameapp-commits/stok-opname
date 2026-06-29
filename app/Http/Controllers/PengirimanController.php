<?php

namespace App\Http\Controllers;

use App\Models\PengirimanBarang;
use App\Models\Product;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Cabang;
use App\Models\StockCabang;

class PengirimanController extends Controller
{
    public function index()
    {
        $data = PengirimanBarang::with('user')
            ->latest()
            ->get();

        return view('opname.admin.pengiriman.index', compact('data'));
    }

    // 🔥 FIX: otomatis ambil stok menipis
    public function create(Request $request)
    {
        $cabangs = Cabang::all();
    
        $products = collect();
    
        if ($request->cabang_id) {
    
            $products = StockCabang::with('product')
                ->where('cabang_id', $request->cabang_id)
                ->whereColumn('stock', '<=', 'min_stock')
                ->get();
        }
    
        return view(
            'opname.admin.pengiriman.create',
            compact('cabangs', 'products')
        );
    }

    public function store(Request $request)
{
    $stocks = StockCabang::with('product')
        ->where('cabang_id', $request->cabang_id)
        ->whereColumn('stock', '<=', 'min_stock')
        ->get();

    $cabang = Cabang::findOrFail($request->cabang_id);

    $pengiriman = PengirimanBarang::create([
        'nomor_surat' => 'SJ/'.date('Ymd').'/'.rand(100,999),
        'tujuan' => $cabang->nama,
        'tanggal_kirim' => now(),
        'status' => 'dikirim',
        'created_by' => auth()->id()
    
    ]);

    foreach ($stocks as $stock) {

        $qty = max(0, ($stock->min_stock + 10) - $stock->stock);

        $pengiriman->details()->create([
            'product_id' => $stock->product_id,
            'qty' => $qty
        ]);
    }

    return redirect()
        ->route('admin.pengiriman.index')
        ->with('success', 'Surat jalan berhasil dibuat');
}

    public function show($id)
    {
        $pengiriman = PengirimanBarang::with('details.product','user')
            ->findOrFail($id);

        return view('opname.admin.pengiriman.surat-jalan', compact('pengiriman'));
    }

    // 🔥 PDF
    public function pdf($id)
    {
        $pengiriman = PengirimanBarang::with(
            'details.product',
            'user'
        )->findOrFail($id);
    
        return view(
            'opname.admin.pengiriman.pdf',
            compact('pengiriman')
        );
    }
}