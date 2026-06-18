<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // 1. Tabel Toko
        Schema::create('stores', function (Blueprint $table) {
            $table->id();
            $table->string('nama_toko');
            $table->string('kota');
            $table->text('alamat');
            $table->timestamps();
        });

        // 2. Modifikasi Tabel Users (Tambah Role & Store ID)
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['owner', 'manager', 'supervisor', 'kasir', 'gudang'])->default('kasir')->after('password');
            $table->foreignId('store_id')->nullable()->after('role')->constrained('stores')->onDelete('set null');
        });

        // 3. Tabel Produk
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('sku')->unique();
            $table->string('nama_barang');
            $table->integer('harga_beli');
            $table->integer('harga_jual');
            $table->timestamps();
        });

        // 4. Tabel Stok Per Cabang
        Schema::create('store_product', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained('stores')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->integer('stok')->default(0);
            $table->timestamps();
        });

        // 5. Tabel Transaksi
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_nota')->unique();
            $table->foreignId('store_id')->constrained('stores');
            $table->foreignId('user_id')->constrained('users');
            $table->integer('total_harga');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('store_product');
        Schema::dropIfExists('products');
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['store_id']);
            $table->dropColumn(['role', 'store_id']);
        });
        Schema::dropIfExists('stores');
    }
};