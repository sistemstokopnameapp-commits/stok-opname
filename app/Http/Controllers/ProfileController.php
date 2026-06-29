<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\StockOpname;
use App\Models\User;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /*
    |--------------------------------------------------------------------------
    | PROFILE PAGE
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $user = Auth::user();

        $role = strtolower($user->role);

        $totalOpname = StockOpname::count();

        /*
        |--------------------------------------------------------------------------
        | ADMIN
        |--------------------------------------------------------------------------
        */

        if ($role === 'admin') {

            $totalUsers = User::count();

            $totalProducts = Product::count();

            $totalLowStock = Product::where(
                'current_stock',
                '<=',
                5
            )->count();

            return view(
                'opname.admin.profile.index',
                compact(
                    'user',
                    'totalOpname',
                    'totalUsers',
                    'totalProducts',
                    'totalLowStock'
                )
            );
        }

        /*
        |--------------------------------------------------------------------------
        | MANAGER
        |--------------------------------------------------------------------------
        */

        if ($role === 'manager') {

            $totalOutlet = 3;

            $totalCrew = User::where(
                'role',
                'crew'
            )->count();

            $totalMonitoring = StockOpname::count();

            return view(
                'opname.manager.profile.index',
                compact(
                    'user',
                    'totalOpname',
                    'totalOutlet',
                    'totalCrew',
                    'totalMonitoring'
                )
            );
        }

        /*
        |--------------------------------------------------------------------------
        | CREW
        |--------------------------------------------------------------------------
        */

        if ($role === 'crew') {

            $shift = 'Shift 1';

            $todayInput = StockOpname::whereDate(
                'created_at',
                today()
            )->count();

            $totalRestock = Product::where(
                'current_stock',
                '<=',
                5
            )->count();

            return view(
                'opname.crew.profile.index',
                compact(
                    'user',
                    'totalOpname',
                    'shift',
                    'todayInput',
                    'totalRestock'
                )
            );
        }

        abort(403, 'Role tidak dikenali.');
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE PROFILE
    |--------------------------------------------------------------------------
    */

    public function update(Request $request)
    {
        $user = Auth::user();
    
        $request->validate([
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|email',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);
    
        if ($request->filled('name')) {
            $user->name = $request->name;
        }
    
        if ($request->filled('email')) {
            $user->email = $request->email;
        }
    
        // UPLOAD FOTO
        if ($request->hasFile('photo')) {
    
            // Hapus foto lama
            if ($user->photo) {
                Storage::disk('public')->delete($user->photo);
            }
    
            // Simpan foto baru
            $photo = $request->file('photo')->store(
                'profile',
                'public'
            );
    
            $user->photo = $photo;
        }
    
        $user->save();
    
        return back()->with(
            'success',
            'Profil berhasil diperbarui'
        );
    }
}