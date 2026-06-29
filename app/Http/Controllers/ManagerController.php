<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\StockOpname;
use App\Models\StockCabang;
use App\Models\PengirimanBarang;
use App\Models\User;
use App\Models\Cabang;

class ManagerController extends Controller
{
    public function index()
    {
        $products = Product::all();

        $labels = $products->pluck('name');
        $stocks = $products->pluck('current_stock');

        $pending = StockOpname::where(
            'status',
            'pending'
        )->count();

        $lowStockCabang = StockCabang::whereColumn(
            'stock',
            '<=',
            'min_stock'
        )->count();

        $totalPengiriman = PengirimanBarang::count();

        $transactions = StockOpname::with(
            'details.product',
            'user'
        )
        ->latest()
        ->take(10)
        ->get();

        $totalProducts = Product::count();

        $totalStocks = Product::sum(
            'current_stock'
        );

        $lowStocks = Product::where(
            'current_stock',
            '<',
            10
        )->count();

        $totalTransactions = StockOpname::count();

        return view(
            'opname.manager.dashboard',
            compact(
                'labels',
                'stocks',
                'transactions',
                'totalProducts',
                'totalStocks',
                'lowStocks',
                'totalTransactions',
                'pending',
                'lowStockCabang',
                'totalPengiriman'
            )
        );
    }

    public function profile()
    {
        $user = auth()->user();

        $totalCrew = User::count();

        $totalOutlet = Cabang::count();

        $totalMonitoring = StockOpname::count();

        return view(
            'opname.manager.profile.index',
            compact(
                'user',
                'totalCrew',
                'totalOutlet',
                'totalMonitoring'
            )
        );
    }

    public function pending()
    {
        $opnames = StockOpname::with(
            'user',
            'details.product'
        )
        ->where('status', 'pending')
        ->latest()
        ->get();

        return view(
            'opname.manager.pending',
            compact('opnames')
        );
    }
}