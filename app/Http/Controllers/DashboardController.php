<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // 1. OPSI UNTUK OWNER (PAK JAYUSMAN)
        if ($user->role === 'owner') {
            $total_cabang = DB::table('stores')->count();
            $total_pendapatan = DB::table('transactions')->sum('total_harga');
            
            $stok_kritis = DB::table('store_product')
                ->join('products', 'store_product.product_id', '=', 'products.id')
                ->join('stores', 'store_product.store_id', '=', 'stores.id')
                ->where('store_product.stok', '<', 10)
                ->select('stores.nama_toko', 'products.nama_barang', 'store_product.stok')
                ->get();

            return view('dashboard.owner', compact('total_cabang', 'total_pendapatan', 'stok_kritis'));
        }

        // 2. OPSI UNTUK PEGAWAI CABANG (Manager, SPV, Kasir, Gudang)
        $toko = DB::table('stores')->where('id', $user->store_id)->first();
        $total_transaksi_cabang = DB::table('transactions')->where('store_id', $user->store_id)->count();
        
        // Ambil data log transaksi toko saat ini (Untuk dibaca Manager & SPV)
        $all_transactions = DB::table('transactions')
            ->join('users', 'transactions.user_id', '=', 'users.id')
            ->where('transactions.store_id', $user->store_id)
            ->select('transactions.*', 'users.name as nama_operator')
            ->orderBy('transactions.id', 'desc')
            ->get();

        // Ambil data stok barang toko saat ini (Untuk dikelola Gudang)
        $daftar_stok = DB::table('store_product')
            ->join('products', 'store_product.product_id', '=', 'products.id')
            ->where('store_product.store_id', $user->store_id)
            ->select('store_product.id as store_product_id', 'products.nama_barang', 'store_product.stok')
            ->get();

        return view('dashboard.pegawai', compact('toko', 'total_transaksi_cabang', 'all_transactions', 'daftar_stok'));
    }

    // Fitur Tambahan: Kasir bisa input transaksi tiruan
    public function simulasiTransaksi(Request $request)
    {
        $request->validate(['total_harga' => 'required|numeric|min:1000']);
        
        DB::table('transactions')->insert([
            'nomor_nota' => 'TRX-' . date('Ymd') . '-' . rand(100, 999),
            'store_id' => Auth::user()->store_id,
            'user_id' => Auth::user()->id,
            'total_harga' => $request->total_harga,
            'created_at' => now(), 'updated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Transaksi kasir berhasil dicatat!');
    }

    // Fitur Tambahan: Gudang bisa update sisa stok barang fisik
    public function updateStok(Request $request)
    {
        $request->validate([
            'store_product_id' => 'required',
            'stok_baru' => 'required|numeric|min:0'
        ]);

        DB::table('store_product')
            ->where('id', $request->store_product_id)
            ->update(['stok' => $request->stok_baru, 'updated_at' => now()]);

        return redirect()->back()->with('success', 'Stok gudang berhasil diperbarui!');
    }
    

    public function storeProduct(Request $request)
    {
        
        $request->validate([
            'product_name' => 'required|string|max:255',
            'sku' => 'required|string|unique:products,sku|max:50',
            'price' => 'required|numeric|min:0',
        ]);

        
        Product::create([
            'name' => $request->product_name,
            'sku' => $request->sku,
            'price' => $request->price,
            
        ]);

        
        return redirect()->back()->with('success', 'Produk baru berhasil didaftarkan ke sistem pusat!');
    }
}