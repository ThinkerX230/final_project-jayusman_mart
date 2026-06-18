<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    // Halaman Utama Laporan untuk memilih tanggal
    public function index()
    {
        $toko = DB::table('stores')->where('id', Auth::user()->store_id)->first();
        return view('dashboard.report_index', compact('toko'));
    }

    // Proses Cetak Laporan Transaksi
public function printTransaction(Request $request)
{
    $request->validate([
        'start_date' => 'required|date',
        'end_date' => 'required|date|after_or_equal:start_date',
    ]);

    $store_id = Auth::user()->store_id;
    $toko = DB::table('stores')->where('id', $store_id)->first();

    // KODE SUPREMASI: Menggunakan format string tanggal Y-m-d yang dijamin tembus di MySQL
    $transactions = DB::table('transactions')
        ->join('users', 'transactions.user_id', '=', 'users.id')
        ->where('transactions.store_id', $store_id)
        ->whereBetween('transactions.created_at', [$request->start_date . ' 00:00:00', $request->end_date . ' 23:59:59'])
        ->select('transactions.*', 'users.name as nama_kasir')
        ->get();

    return view('dashboard.print_transaction', compact('transactions', 'toko', 'request'));
}

    // Proses Cetak Laporan Stok Barang
    public function printStock()
    {
        $store_id = Auth::user()->store_id;
        $toko = DB::table('stores')->where('id', $store_id)->first();

        // Ambil stok barang yang ada di cabang manajer saat ini
        $stocks = DB::table('store_product')
            ->join('products', 'store_product.product_id', '=', 'products.id')
            ->where('store_product.store_id', $store_id)
            ->select('products.sku', 'products.nama_barang', 'products.harga_jual', 'store_product.stok')
            ->get();

        return view('dashboard.print_stock', compact('stocks', 'toko'));
    }
}