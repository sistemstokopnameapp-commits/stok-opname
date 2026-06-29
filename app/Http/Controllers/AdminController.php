<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use App\Models\Product;
use App\Models\StockOpname;
use App\Models\User;
use App\Models\Category;
use App\Models\AuditLog;
use App\Models\PengirimanBarang;
use App\Models\DetailPengiriman;
use App\Models\Cabang;
use App\Models\StockCabang;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DASHBOARD ADMIN
    |--------------------------------------------------------------------------
    */

    public function index()
{
    $products = Product::with('category')
        ->orderBy('name')
        ->get();

    $categories = Category::all();

    $users = User::latest()
        ->take(5)
        ->get();

        $logs = AuditLog::with('user')
        ->latest()
        ->take(10)
        ->get();
    $totalStock = Product::sum('current_stock');

    $lowStockCount = Product::where(
        'current_stock',
        '<',
        10
    )->count();

    $totalUsers = User::count();

    return view(
        'opname.admin.dashboard',
        compact(
            'products',
            'categories',
            'users',
            'logs',
            'totalStock',
            'lowStockCount',
            'totalUsers'
        )
    );
    $stokCabangMenipis = StockCabang::whereColumn(
        'stock',
        '<=',
        'min_stock'
    )->count();
    $cabangs = Cabang::withCount('stocks')->get();
}

    /*
    |--------------------------------------------------------------------------
    | INVENTORY
    |--------------------------------------------------------------------------
    */

    public function manageInventory()
    {
        $products = Product::with('category')
            ->orderBy('name')
            ->get();

        $categories = Category::orderBy('name')->get();

        return view(
            'admin.inventory.index',
            compact(
                'products',
                'categories'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PRODUCT MANAGEMENT
    |--------------------------------------------------------------------------
    */

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:products,name',
            'category_id' => 'required|exists:categories,id',
            'unit' => 'required',
            'conversion_value' => 'required|numeric'
        ]);

        $product = Product::create([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'unit' => $request->unit,
            'conversion_value' => $request->conversion_value,
            'min_stock' => $request->min_stock ?? 0,
            'current_stock' => $request->current_stock ?? 0,
        ]);
        
        AuditLog::create([
            'user_id' => auth()->id(),
            'activity' => 'Tambah Barang',
            'description' => 'Menambahkan barang '.$product->name
        ]);
        return redirect()
            ->back()
            ->with(
                'success',
                'Barang baru berhasil ditambahkan!'
            );
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);
    
        $product->update([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'unit' => $request->unit,
            'conversion_value' => $request->conversion_value,
            'min_stock' => $request->min_stock,
            'current_stock' => $request->current_stock,
        ]);
    
        AuditLog::create([
            'user_id' => auth()->id(),
            'activity' => 'Edit Barang',
            'description' => 'Mengubah barang '.$product->name
        ]);
    
        return back()->with(
            'success',
            'Barang berhasil diperbarui'
        );
    }


    public function destroyProduct($id)
{
    $product = Product::findOrFail($id);

    $namaProduk = $product->name;

    $product->delete();

    AuditLog::create([
        'user_id' => auth()->id(),
        'activity' => 'Hapus Barang',
        'description' => 'Menghapus barang '.$namaProduk
    ]);

    return redirect()
        ->back()
        ->with(
            'success',
            'Barang berhasil dihapus!'
        );
}

    /*
    |--------------------------------------------------------------------------
    | pengiriman - PRINT SURAT
    |--------------------------------------------------------------------------
    */
    public function pengiriman()
    {
        $data = PengirimanBarang::latest()->paginate(10);
    
        return view('opname.admin.pengiriman.index', compact('data'));
    }
    public function storePengiriman(Request $request)
{
    $pengiriman = PengirimanBarang::create([
        'nomor_surat' => 'SJ-' . now()->format('YmdHis'),
        'tujuan' => $request->tujuan,
        'tanggal_kirim' => now(),
        'status' => 'dikirim',
        'created_by' => auth()->id()
    ]);

    foreach ($request->product_id as $i => $product_id) {

        DetailPengiriman::create([
            'pengiriman_id' => $pengiriman->id,
            'product_id' => $product_id,
            'qty' => $request->qty[$i]
        ]);

        // 🔥 otomatis kurangi stok
        $p = Product::find($product_id);
        $p->decrement('current_stock', $request->qty[$i]);
    }

    return redirect()->route('admin.pengiriman');
}
public function printPengiriman($id)
{
    $pengiriman = PengirimanBarang::with('details.product', 'user')
        ->findOrFail($id);

    return view('opname.admin.pengiriman.surat-jalan', compact('pengiriman'));
}
    /*
    |--------------------------------------------------------------------------
    | USER MANAGEMENT
    |--------------------------------------------------------------------------
    */

    public function users()
    {
        $users = User::latest()->paginate(10);

        return view(
            'opname.admin.users.index',
            compact('users')
        );
    }

    public function createUser()
{
    $cabangs = Cabang::all();

    return view(
        'opname.admin.users.create',
        compact('cabangs')
    );
}

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role,
            'cabang_id' => $request->cabang_id,
            'status' => 1
        ]);

        AuditLog::create([
            'user_id' => auth()->id(),
            'activity' => 'Tambah User',
            'description' => 'Menambahkan user '.$user->name
        ]);

        return redirect()
            ->route('admin.users')
            ->with(
                'success',
                'User berhasil ditambahkan'
            );
    }

    public function editUser($id)
{
    $user = User::findOrFail($id);

    $cabangs = Cabang::all();

    return view(
        'opname.admin.users.edit',
        compact('user', 'cabangs')
    );
}

    public function updateUser(
        Request $request,
        $id
    )
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'role' => 'required'
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'cabang_id' => $request->cabang_id
        ]);
        AuditLog::create([
            'user_id' => auth()->id(),
            'activity' => 'Edit User',
            'description' => 'Mengubah data user '.$user->name
        ]);
        return redirect()
            ->route('admin.users')
            ->with(
                'success',
                'User berhasil diperbarui'
            );
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);

$namaUser = $user->name;

$user->delete();

AuditLog::create([
    'user_id' => auth()->id(),
    'activity' => 'Hapus User',
    'description' => 'Menghapus user '.$namaUser
]);
        return redirect()
            ->route('admin.users')
            ->with(
                'success',
                'User berhasil dihapus'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | CATEGORY MANAGEMENT
    |--------------------------------------------------------------------------
    */

    public function kategori()
    {
        $categories = Category::with('products')
            ->latest()
            ->get();

        return view(
            'opname.admin.kategori.index',
            compact('categories')
        );
    }

    public function createKategori()
    {
        return view(
            'opname.admin.kategori.create'
        );
    }

    public function storeKategori(
        Request $request
    )
    {
        $request->validate([
            'name' => 'required|unique:categories,name'
        ]);

        Category::create([
            'name' => $request->name
        ]);

        return redirect()
            ->route('admin.kategori')
            ->with(
                'success',
                'Kategori berhasil ditambahkan'
            );
    }

    public function editKategori($id)
    {
        $category = Category::findOrFail($id);

        return view(
            'opname.admin.kategori.edit',
            compact('category')
        );
    }

    public function updateKategori(
        Request $request,
        $id
    )
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required'
        ]);

        $category->update([
            'name' => $request->name
        ]);

        return redirect()
            ->route('admin.kategori')
            ->with(
                'success',
                'Kategori berhasil diperbarui'
            );
    }

    public function deleteKategori($id)
    {
        Category::findOrFail($id)->delete();

        return redirect()
            ->route('admin.kategori')
            ->with(
                'success',
                'Kategori berhasil dihapus'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | AUDIT LOG
    |--------------------------------------------------------------------------
    */

    public function audit()
{
    $logs = AuditLog::with('user')
        ->latest()
        ->paginate(20);

    return view(
        'opname.admin.audit.index',
        compact('logs')
    );
}

    /*
    |--------------------------------------------------------------------------
    | BACKUP DATABASE
    |--------------------------------------------------------------------------
    */

    public function backup()
    {
        return view(
            'opname.admin.backup.index'
        );
    }

    public function downloadBackup()
    {
        return back()->with(
            'success',
            'Backup database berhasil dibuat.'
        );
    }

    public function restoreBackup(
        Request $request
    )
    {
        $request->validate([
            'backup_file' => 'required|file'
        ]);

        $request->file(
            'backup_file'
        )->store('restore');

        return back()->with(
            'success',
            'File backup berhasil diupload'
        );
    }

    public function laporan(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;
    
        $query = StockOpname::with([
            'user',
            'details.product'
        ]);
    
        if($bulan){
            $query->whereMonth('tanggal',$bulan);
        }
    
        if($tahun){
            $query->whereYear('tanggal',$tahun);
        }
    
        $laporan = $query
            ->latest()
            ->get();
    
        return view(
            'opname.admin.laporan.index',
            compact(
                'laporan',
                'bulan',
                'tahun'
            )
        );
    }

    public function laporanPdf(Request $request)
{
    $bulan = $request->bulan;
    $tahun = $request->tahun;

    $query = StockOpname::with([
        'user',
        'details.product'
    ]);

    if ($bulan) {
        $query->whereMonth('tanggal', $bulan);
    }

    if ($tahun) {
        $query->whereYear('tanggal', $tahun);
    }

    $laporan = $query->latest()->get();

    return view(
        'opname.admin.laporan.pdf',
        compact(
            'laporan',
            'bulan',
            'tahun'
        )
    );
}
public function laporanDetail($id)
{
    $opname = StockOpname::with([
        'user',
        'details.product'
    ])->findOrFail($id);

    return view(
        'opname.admin.laporan.detail',
        compact('opname')
    );
}

public function laporanDetailPdf($id)
{
    $opname = StockOpname::with([
        'user',
        'details.product'
    ])->findOrFail($id);

    return view(
        'opname.admin.laporan.detail-pdf',
        compact('opname')
    );
}
    
}