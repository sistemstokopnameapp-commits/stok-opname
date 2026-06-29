<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StockOpnameController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\ProfileController;
use App\Models\User;
use App\Http\Controllers\PengirimanController;

/*
|--------------------------------------------------------------------------
| GUEST ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('opname.welcome');
})->name('home');

/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/

// LOGIN
Route::get('/login', function () {
    return view('opname.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.post');


// REGISTER
Route::get('/register', function () {
    return view('opname.register');
})->name('register');

Route::post('/register', [AuthController::class, 'register_post'])
    ->name('register.post');


/*
|--------------------------------------------------------------------------
| EMAIL VERIFICATION
|--------------------------------------------------------------------------
*/

Route::get('/email/verify/{id}/{hash}', function ($id, $hash) {

    $user = User::findOrFail($id);

    if (! hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
        abort(403);
    }

    if (! $user->hasVerifiedEmail()) {
        $user->markEmailAsVerified();
        $user->status = 1;
        $user->save();
    }

    return redirect('/login')
        ->with('success', 'Email berhasil diverifikasi, silakan login');

})->middleware(['signed'])->name('verification.verify');


/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile.index');

    Route::put('/profile/update', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */

    Route::middleware(['checkrole:admin'])->group(function () {

        Route::get('/dashboard/admin', [AdminController::class, 'index'])
            ->name('admin.dashboard');

        Route::post('/admin/product', [AdminController::class, 'storeProduct'])
            ->name('admin.product.store');

        Route::put('/admin/product/{id}', [AdminController::class, 'updateProduct'])
            ->name('admin.product.update');

        Route::delete('/admin/product/{id}', [AdminController::class, 'destroyProduct'])
            ->name('admin.product.destroy');

        Route::get('/admin/print/{id}', [AdminController::class, 'printSurat'])
            ->name('admin.print');

        Route::get('/admin/inventory', [AdminController::class, 'manageInventory'])
            ->name('admin.inventory');
            Route::get('/admin/users', [AdminController::class,'users'])
    ->name('admin.users');

Route::get('/admin/users/create', [AdminController::class,'createUser'])
    ->name('admin.users.create');

Route::post('/admin/users/store', [AdminController::class,'storeUser'])
    ->name('admin.users.store');

Route::get('/admin/users/{id}/edit', [AdminController::class,'editUser'])
    ->name('admin.users.edit');

Route::put('/admin/users/{id}', [AdminController::class,'updateUser'])
    ->name('admin.users.update');

Route::delete('/admin/users/{id}', [AdminController::class,'deleteUser'])
    ->name('admin.users.delete');

    Route::get(
        '/admin/laporan',
        [AdminController::class,'laporan']
    )->name('admin.laporan');
    
    Route::get(
        '/admin/laporan/pdf',
        [AdminController::class,'laporanPdf']
    )->name('admin.laporan.pdf');

    Route::get(
        '/admin/laporan/{id}',
        [AdminController::class,'laporanDetail']
        )->name('admin.laporan.detail');
        
        Route::get(
        '/admin/laporan/{id}/pdf',
        [AdminController::class,'laporanDetailPdf']
        )->name('admin.laporan.detail.pdf');

    Route::prefix('admin')->middleware(['checkrole:admin'])->group(function () {

        // =====================
        // PENGIRIMAN BARANG
        // =====================
        Route::prefix('pengiriman')->group(function () {
    
            Route::get('/', [PengirimanController::class,'index'])
                ->name('admin.pengiriman.index');
    
            Route::get('/create', [PengirimanController::class,'create'])
                ->name('admin.pengiriman.create');
    
            Route::post('/store', [PengirimanController::class,'store'])
                ->name('admin.pengiriman.store');
    
            Route::get('/{id}/surat', [PengirimanController::class,'show'])
                ->name('admin.pengiriman.surat-jalan');
    
            Route::get('/{id}/pdf', [PengirimanController::class,'pdf'])
                ->name('admin.pengiriman.pdf');
        });
    
    });
    // =====================
// KATEGORI
// =====================

Route::get('/admin/kategori', [AdminController::class,'kategori'])
->name('admin.kategori');

Route::get('/admin/kategori/create', [AdminController::class,'createKategori'])
->name('admin.kategori.create');

Route::post('/admin/kategori/store', [AdminController::class,'storeKategori'])
->name('admin.kategori.store');

Route::get('/admin/kategori/{id}/edit', [AdminController::class,'editKategori'])
->name('admin.kategori.edit');

Route::put('/admin/kategori/{id}', [AdminController::class,'updateKategori'])
->name('admin.kategori.update');

Route::delete('/admin/kategori/{id}', [AdminController::class,'deleteKategori'])
->name('admin.kategori.delete');
    
    // =====================
// AUDIT LOG
// =====================

Route::get('/admin/audit', [AdminController::class,'audit'])
->name('admin.audit');

// =====================
// BACKUP DATABASE
// =====================

Route::get('/admin/backup', [AdminController::class,'backup'])
    ->name('admin.backup');

Route::get('/admin/backup/download', [AdminController::class,'downloadBackup'])
    ->name('admin.backup.download');

Route::post('/admin/backup/restore', [AdminController::class,'restoreBackup'])
    ->name('admin.backup.restore');
});
    /*
    |--------------------------------------------------------------------------
    | MANAGER
    |--------------------------------------------------------------------------
    */

    Route::middleware(['checkrole:manager'])->group(function () {

        Route::get('/dashboard/manager', [ManagerController::class, 'index'])
            ->name('manager.dashboard');
    
        // TULIS ROUTE BARU INI
        Route::get('/dashboard/manager/profile', [ManagerController::class, 'profile'])
            ->name('manager.profile');
    
        Route::post('/manager/opname/{id}/approve', [StockOpnameController::class, 'approve'])
            ->name('manager.approve');
    
        Route::post('/manager/opname/{id}/reject', [StockOpnameController::class, 'reject'])
            ->name('manager.reject');
            Route::get(
                '/manager/opname/pending',
                [ManagerController::class,'pending']
            )->name('manager.opname.pending');
            
    });

    /*
    |--------------------------------------------------------------------------
    | CREW
    |--------------------------------------------------------------------------
    */

    Route::middleware(['checkrole:crew'])->group(function () {

        // DASHBOARD CREW
        Route::get('/dashboard/crew', [StockOpnameController::class, 'index'])
            ->name('crew.dashboard');
            Route::get('/opname/history', [StockOpnameController::class, 'history'])
            ->name('opname.history');

        // ✅ FIX: opname.index (INI YANG KAMU LUPA)
        Route::get('/opname', [StockOpnameController::class, 'index'])
            ->name('opname.index');

        // CREATE OPNAME
        Route::get('/opname/create', [StockOpnameController::class, 'create'])
            ->name('opname.create');

        // STORE OPNAME
        Route::post('/opname/store', [StockOpnameController::class, 'store'])
            ->name('opname.store');

        // RESTOCK (PASTIKAN METHOD ADA DI CONTROLLER)
        Route::get('/restock', [StockOpnameController::class, 'restock'])
            ->name('restock.index');

        // BARANG MASUK
        Route::get(
            '/barang-masuk',
            [StockOpnameController::class,'inputSuratJalan']
        )->name('barang.masuk');
        
        Route::post(
            '/barang-masuk/store',
            [StockOpnameController::class,'storeSuratJalan']
        )->name('barang.store');
        Route::get('/crew/penerimaan/{id}', [StockOpnameController::class, 'showPenerimaan']);
        Route::post('/crew/penerimaan/store', [StockOpnameController::class, 'storeSuratJalan']);
        Route::get('/restock', [StockOpnameController::class, 'restock'])->name('restock.index');
Route::post('/restock/store', [StockOpnameController::class, 'storeRestock'])->name('restock.store');
 }); 


 Route::get('/stock-opname/{id}/pdf',
 [StockOpnameController::class, 'cetakPdf'])
 ->name('stockopname.pdf');

});