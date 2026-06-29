<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\StockOpname;
use Illuminate\Support\Facades\Auth;
use App\Models\StockCabang;
use Barryvdh\DomPDF\Facade\Pdf;

class StockOpnameController extends Controller
{
    public function index()
{
    $products = StockCabang::with('product')
    ->where(
        'cabang_id',
        auth()->user()->cabang_id
    )
    ->paginate(10);

    $lowStockProducts = Product::where('current_stock', '<=', 5)->get();

    $history = StockOpname::with(['user', 'validator', 'details.product'])
        ->latest()
        ->get();

    $lowStock = Product::where('current_stock', '<=', 10)->count();

    // CHART DATA
    $chartLabels = Product::pluck('name');

    $chartStocks = Product::pluck('current_stock');

    return view('opname.crew.dashboard', compact(
        'products',
        'history',
        'lowStock',
        'lowStockProducts',
        'chartLabels',
        'chartStocks'
    ));
}

    public function create()
    {
        $products = Product::with('category')
    ->orderBy('category_id')
    ->orderBy('name')
    ->get();

        return view('opname.crew.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date'
        ]);
        if (!$request->has('items')) {
            return back()->with('error', 'Tidak ada data input');
        }

        // 1. HEADER
        $opname = StockOpname::create([
            'user_id' => Auth::id(),
            'tanggal' => now(),
            'keterangan' => 'Input stok oleh crew',
            'status' => 'pending'
        ]);
        
        // 2. DETAIL
        foreach ($request->items as $productId => $data) {

            $product = Product::find($productId);
            if (!$product) continue;

            $gudang = (float) ($data['gudang'] ?? 0);
            $bar = (float) ($data['bar'] ?? 0);

            $total = ($gudang * ($product->conversion_value ?? 1)) + $bar;

            $selisih = $total - $product->current_stock;

            $opname->details()->create([
                'product_id' => $productId,
                'gudang' => $gudang,
                'bar' => $bar,
                'stok_sistem' => $product->current_stock,
                'stok_fisik' => $total,
                'selisih' => $selisih
            ]);

         
            StockCabang::updateOrCreate(
                [
                    'cabang_id' => auth()->user()->cabang_id,
                    'product_id' => $productId
                ],
                [
                    'stock' => $total,
                    'min_stock' => $product->min_stock
                ]
            );
        }

        return redirect()
            ->route('crew.dashboard')
            ->with('success', 'Stock opname berhasil disimpan');
    }

    public function approve($id)
    {
        $opname = StockOpname::findOrFail($id);

        $opname->update([
            'status' => 'approved',
            'approved_by' => Auth::id()
        ]);

        return back()->with('success', 'Disetujui');
    }

    public function reject($id)
    {
        $opname = StockOpname::findOrFail($id);

        $opname->update([
            'status' => 'rejected',
            'approved_by' => Auth::id()
        ]);

        return back()->with('success', 'Ditolak');
    }
    public function storeRestock(Request $request)
    {
        foreach ($request->items as $productId => $qty) {
    
            if ($qty > 0) {
                StockCabang::where('product_id', $productId)
                    ->where('cabang_id', auth()->user()->cabang_id)
                    ->increment('stock', $qty);
            }
        }
    
        return redirect()
            ->back()
            ->with('success', 'Restock berhasil disimpan');
    }
    public function restock()
{
    $products = StockCabang::with(['product.category'])
        ->where('cabang_id', auth()->user()->cabang_id)
        ->whereColumn('stock', '<=', 'min_stock')
        ->get();

    return view('opname.crew.restock', compact('products'));
}
public function history()
{
    $history = StockOpname::with(
            'details.product'
        )
        ->where(
            'user_id',
            auth()->id()
        )
        ->latest()
        ->get();

    return view(
        'opname.crew.history',
        compact('history')
    );
}

public function inputSuratJalan()
{
    $suratJalan = PengirimanBarang::with(
        'details.product'
    )
    ->where('status', 'dikirim')
    ->get();

    return view(
        'opname.crew.barang-masuk',
        compact('suratJalan')
    );
}
public function storeSuratJalan(Request $request)
{
    $pengiriman = PengirimanBarang::with('details')
        ->findOrFail($request->pengiriman_id);

    foreach ($pengiriman->details as $detail) {

        $stock = StockCabang::firstOrCreate(
            [
                'cabang_id' => auth()->user()->cabang_id,
                'product_id' => $detail->product_id
            ],
            [
                'stock' => 0,
                'min_stock' => 10
            ]
        );

        $stock->increment(
            'stock',
            $detail->qty
        );
    }

    $pengiriman->update([
        'status' => 'diterima'
    ]);

    return redirect()
        ->route('crew.dashboard')
        ->with(
            'success',
            'Barang berhasil diterima dan stok cabang bertambah'
        );
}

public function showPenerimaan($id)
{
    $suratJalan = PengirimanBarang::with('details.product')
        ->findOrFail($id);

    return view('opname.crew.penerimaan', compact('suratJalan'));
}
public function cetakPdf($id)
{
    $opname = StockOpname::with([
        'user',
        'details.product'
    ])->findOrFail($id);

    return view(
        'opname.crew.pdf',
        compact('opname')
    );
}
}