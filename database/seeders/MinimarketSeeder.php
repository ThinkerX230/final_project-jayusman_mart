<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class MinimarketSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Bersihkan Data Lama
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('transactions')->truncate();
        DB::table('store_product')->truncate();
        DB::table('products')->truncate();
        DB::table('users')->truncate();
        DB::table('stores')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 2. Buat 2 Cabang Toko (Multi-Cabang)
        $storeCianjur = DB::table('stores')->insertGetId([
            'nama_toko' => 'Jayusman Mart Cianjur',
            'kota' => 'Cianjur',
            'alamat' => 'Jl. Raya Cianjur No. 123',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $storeBandung = DB::table('stores')->insertGetId([
            'nama_toko' => 'Jayusman Mart Bandung',
            'kota' => 'Bandung',
            'alamat' => 'Jl. Asia Afrika No. 45',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        // 3. Buat Master Produk (Barang)
        $p1 = DB::table('products')->insertGetId([
            'sku' => 'BRG001', 'nama_barang' => 'Indomie Goreng Spesial', 'harga_beli' => 2500, 'harga_jual' => 3100, 'created_at' => now(), 'updated_at' => now(),
        ]);
        $p2 = DB::table('products')->insertGetId([
            'sku' => 'BRG002', 'nama_barang' => 'Minyak Goreng Bimoli 2L', 'harga_beli' => 28000, 'harga_jual' => 34500, 'created_at' => now(), 'updated_at' => now(),
        ]);
        $p3 = DB::table('products')->insertGetId([
            'sku' => 'BRG003', 'nama_barang' => 'Kopi Kapal Api Mix', 'harga_beli' => 12000, 'harga_jual' => 15000, 'created_at' => now(), 'updated_at' => now(),
        ]);

        // 4. Alokasikan Stok ke Cabang
        // Cabang Cianjur (Kopi kritis cuma ada 5)
        DB::table('store_product')->insert([
            ['store_id' => $storeCianjur, 'product_id' => $p1, 'stok' => 150, 'created_at' => now(), 'updated_at' => now()],
            ['store_id' => $storeCianjur, 'product_id' => $p2, 'stok' => 45, 'created_at' => now(), 'updated_at' => now()],
            ['store_id' => $storeCianjur, 'product_id' => $p3, 'stok' => 5, 'created_at' => now(), 'updated_at' => now()],
        ]);
        // Cabang Bandung
        DB::table('store_product')->insert([
            ['store_id' => $storeBandung, 'product_id' => $p1, 'stok' => 200, 'created_at' => now(), 'updated_at' => now()],
            ['store_id' => $storeBandung, 'product_id' => $p2, 'stok' => 80, 'created_at' => now(), 'updated_at' => now()],
            ['store_id' => $storeBandung, 'product_id' => $p3, 'stok' => 50, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 5. BUAT USER SESUAI STRUKTUR SOAL DOSEN (Password semua: password123)
        
        // OWNER (Pak Jayusman - Tidak terikat cabang)
        User::create([
            'name' => 'Bapak Jayusman (Owner)', 'email' => 'owner@jayusman.com', 'password' => Hash::make('password123'), 'role' => 'owner', 'store_id' => null
        ]);

        // STAF CABANG CIANJUR
        $manager = User::create([
            'name' => 'Ahmad (Manager Cianjur)', 'email' => 'manager@jayusman.com', 'password' => Hash::make('password123'), 'role' => 'manager', 'store_id' => $storeCianjur
        ]);
        User::create([
            'name' => 'Dedi (Supervisor Cianjur)', 'email' => 'spv@jayusman.com', 'password' => Hash::make('password123'), 'role' => 'supervisor', 'store_id' => $storeCianjur
        ]);
        User::create([
            'name' => 'Siti (Kasir Cianjur)', 'email' => 'kasir@jayusman.com', 'password' => Hash::make('password123'), 'role' => 'kasir', 'store_id' => $storeCianjur
        ]);
        User::create([
            'name' => 'Budi (Gudang Cianjur)', 'email' => 'gudang@jayusman.com', 'password' => Hash::make('password123'), 'role' => 'gudang', 'store_id' => $storeCianjur
        ]);

        // 6. Simulasi Transaksi Lama di Cabang Cianjur (Dibuat oleh kasir)
        DB::table('transactions')->insert([
            ['nomor_nota' => 'TRX-20260612-001', 'store_id' => $storeCianjur, 'user_id' => $manager->id, 'total_harga' => 45000, 'created_at' => '2026-06-12 10:00:00', 'updated_at' => '2026-06-12 10:00:00'],
            ['nomor_nota' => 'TRX-20260612-002', 'store_id' => $storeCianjur, 'user_id' => $manager->id, 'total_harga' => 120000, 'created_at' => '2026-06-12 11:30:00', 'updated_at' => '2026-06-12 11:30:00']
        ]);
    }
}