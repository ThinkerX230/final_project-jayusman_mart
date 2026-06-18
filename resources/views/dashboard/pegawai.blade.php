<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Sistem Internal Cabang: ' . ($toko->nama_toko ?? 'Tanpa Cabang')) }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Notifikasi Sukses Aksi -->
            @if(session('success'))
            <div class="p-4 bg-green-100 text-green-800 rounded shadow-sm font-bold">
                ✓ {{ session('success') }}
            </div>
            @endif

            <!-- KARTU IDENTITAS PEGAWAI -->
            <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-indigo-600">
                <h3 class="text-xl font-bold text-gray-800">Selamat Datang, {{ Auth::user()->name }}!</h3>
                <p class="text-sm text-gray-500 mt-1">Anda masuk ke sistem dengan hak akses otoritas: 
                    <span class="px-2 py-0.5 bg-indigo-100 text-indigo-800 rounded-full text-xs font-extrabold uppercase">{{ Auth::user()->role }}</span>
                </p>
            </div>

            <!-- MENU OTOMATIS BERDASARKAN JABATAN (ROLE-BASED VIEW) -->

            <!-- 1. JIKA JABATAN: KASIR (Tugas: Melaksanakan Transaksi) -->
            @if(Auth::user()->role === 'kasir')
            <div class="bg-white p-6 rounded-lg shadow-sm border">
                <h4 class="text-lg font-bold text-gray-700 mb-2">🛒 Interface Mesin Kasir Toko</h4>
                <p class="text-sm text-gray-500 mb-4">Gunakan form di bawah ini untuk mencatat transaksi penjualan pelanggan ke sistem database terpusat.</p>
                <form action="{{ route('kasir.transaksi') }}" method="POST" class="max-w-md space-y-3">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Total Nominal Belanja (Rp)</label>
                        <input type="number" name="total_harga" placeholder="Contoh: 50000" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white font-bold rounded hover:bg-indigo-700 text-xs uppercase tracking-widest">
                        💾 Simpan & Amankan Transaksi
                    </button>
                </form>
            </div>
            @endif

            <!-- 2. JIKA JABATAN: PEGAWAI GUDANG (Tugas: Pengawasan & Keluar Masuk Barang) -->
            @if(Auth::user()->role === 'gudang')
            <div class="bg-white p-6 rounded-lg shadow-sm border">
                <h4 class="text-lg font-bold text-gray-700 mb-2">📦 Kontrol Inventaris Sisa Stok Gudang</h4>
                <p class="text-sm text-gray-500 mb-4">Lakukan pengawasan fisik dan update sisa jumlah stok barang di bawah ini untuk menghindari manipulasi data.</p>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Produk</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stok Sistem</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi Penyesuaian</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($daftar_stok as $stok)
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-900 font-bold">{{ $stok->nama_barang }}</td>
                                <td class="px-6 py-4 text-sm {{ $stok->stok < 10 ? 'text-red-600 font-extrabold' : 'text-gray-600' }}">{{ $stok->stok }} pcs</td>
                                <td class="px-6 py-4">
                                    <form action="{{ route('gudang.update_stok') }}" method="POST" class="flex items-center space-x-2">
                                        @csrf
                                        <input type="hidden" name="store_product_id" value="{{ $stok->store_product_id }}">
                                        <input type="number" name="stok_baru" value="{{ $stok->stok }}" class="w-20 rounded border-gray-300 p-1 text-xs">
                                        <button type="submit" class="px-2 py-1 bg-green-600 text-white font-bold rounded text-xs hover:bg-green-700">Update</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            <!-- 3. JIKA JABATAN: SUPERVISOR & MANAGER (Tugas: Mengawasi Jalannya Proses Transaksi) -->
            @if(Auth::user()->role === 'supervisor' || Auth::user()->role === 'manager')
            <div class="bg-white p-6 rounded-lg shadow-sm border">
                <h4 class="text-lg font-bold text-gray-700 mb-2">👁️ Pengawasan Rekam Log Transaksi (Real-time)</h4>
                <p class="text-sm text-gray-500 mb-4">Berikut adalah seluruh riwayat transaksi penjualan yang terjadi di cabang ini untuk kebutuhan monitoring pengawasan berkala.</p>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Nota</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Waktu Pembuatan</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Operator Input</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total Nilai</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($all_transactions as $at)
                            <tr>
                                <td class="px-6 py-4 text-sm font-mono text-indigo-600 font-bold">{{ $at->nomor_nota }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $at->created_at }}</td>
                                <td class="px-6 py-4 text-sm text-gray-700 font-medium">{{ $at->nama_operator }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900 font-bold text-right">Rp {{ number_format($at->total_harga, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-400">Belum ada rekaman log transaksi hari ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- TOMBOL CETAK LAPORAN HANYA BOLEH MUNCUL UNTUK MANAGER -->
                @if(Auth::user()->role === 'manager')
                <div class="mt-8 border-t pt-6">
                    <h4 class="text-md font-bold mb-3 text-gray-700">Otoritas Cetak Dokumen Manajer:</h4>
                    <a href="{{ route('manager.report') }}" class="inline-flex items-center px-5 py-3 bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-extrabold text-xs uppercase tracking-widest rounded-md border border-yellow-500 shadow-md transition-all duration-200 transform hover:scale-105">
                        📊 <span class="ml-1 text-gray-900">BUKA MENU & CETAK LAPORAN CABANG</span>
                    </a>
                </div>
                @endif
            </div>
            @endif

        </div>
    </div>
</x-app-layout>