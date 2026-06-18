<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Owner - Jayusman Mart pusat</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased">

    <header class="bg-indigo-900 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <span class="text-2xl">👑</span>
                <div>
                    <h1 class="font-black text-lg tracking-wide uppercase">Bapak Jayusman</h1>
                    <p class="text-xs text-indigo-200">Hak Akses: Owner (Pemilik Utama)</p>
                </div>
            </div>
            <div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 font-bold text-xs rounded-xl transition shadow-sm">
                        Keluar Sistem 🚪
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <section class="mb-8">
            <h2 class="text-xl font-extrabold text-gray-900 mb-4">Ringkasan Performa Jaringan Ritel</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <p class="text-sm font-semibold text-gray-400 uppercase tracking-wider">Total Omset Global</p>
                    <p class="text-3xl font-black text-indigo-600 mt-2">Rp 148.500.000</p>
                    <span class="text-xs text-green-500 font-bold">▲ Live Data 5 Cabang</span>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <p class="text-sm font-semibold text-gray-400 uppercase tracking-wider">Cabang Aktif Terintegrasi</p>
                    <p class="text-3xl font-black text-gray-900 mt-2">5 / 5 Cabang</p>
                    <span class="text-xs text-gray-400">Cianjur, Sukabumi, Bandung, dll.</span>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <p class="text-sm font-semibold text-gray-400 uppercase tracking-wider">Total Baris Log Transaksi</p>
                    <p class="text-3xl font-black text-green-600 mt-2">1,240 Transaksi</p>
                    <span class="text-xs text-indigo-500 font-bold">Aman dari manipulasi</span>
                </div>
            </div>
        </section>

        <section class="mb-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-xl font-semibold flex items-center">
                    <span class="mr-2">✅</span> {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-xl">
                    <ul class="list-disc pl-5 text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
                <div class="flex items-center space-x-2 mb-4">
                    <span class="text-xl">➕</span>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Standardisasi Produk & Harga Jual Nasional</h3>
                        <p class="text-xs text-gray-400">Gunakan menu ini untuk mendaftarkan barang baru agar seragam di semua cabang.</p>
                    </div>
                </div>
                
                <form action="{{ route('owner.products.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @csrf
                    
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Nama Barang</label>
                        <input type="text" name="product_name" required value="{{ old('product_name') }}" placeholder="Contoh: Susu Kotak 250ml" 
                               class="w-full px-4 py-2.5 border rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none text-sm transition">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Kode SKU / Barcode</label>
                        <input type="text" name="sku" required value="{{ old('sku') }}" placeholder="Contoh: JM-SSK-01" 
                               class="w-full px-4 py-2.5 border rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none text-sm transition">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Harga Jual Resmi (Rp)</label>
                        <div class="flex">
                            <input type="number" name="price" required value="{{ old('price') }}" placeholder="6000" 
                                   class="w-full px-4 py-2.5 border rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none text-sm transition">
                            <button type="submit" class="ml-3 px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-sm rounded-xl transition shadow-md whitespace-nowrap">
                                Simpan Data
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </section>

        <section class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-red-50 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <span class="text-xl">⚠️</span>
                    <div>
                        <h3 class="text-lg font-bold text-red-900">Sistem Peringatan Dini: Stok Kritis (&lt; 10 Pcs)</h3>
                        <p class="text-xs text-red-700">Segera sidak cabang bersangkutan jika ada kejanggalan sisa produk di lapangan.</p>
                    </div>
                </div>
                <span class="px-3 py-1 bg-red-200 text-red-800 rounded-full text-xs font-extrabold animate-pulse">Butuh Tindakan</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-500 text-xs font-bold uppercase border-b">
                            <th class="p-4">Nama Cabang</th>
                            <th class="p-4">Kode SKU</th>
                            <th class="p-4">Nama Produk</th>
                            <th class="p-4">Harga Jual</th>
                            <th class="p-4 text-center">Sisa Stok Fisik</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y text-sm text-gray-700">
                        <tr class="hover:bg-gray-50">
                            <td class="p-4 font-bold text-gray-900">Jayusman Mart Cianjur</td>
                            <td class="p-4 text-mono text-gray-500">JM-MIE-02</td>
                            <td class="p-4">Mie Instan Goreng Pedas</td>
                            <td class="p-4">Rp 3.500</td>
                            <td class="p-4 text-center"><span class="px-2.5 py-1 bg-red-100 text-red-800 rounded-md font-bold text-xs">3 Pcs</span></td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="p-4 font-bold text-gray-900">Jayusman Mart Bandung</td>
                            <td class="p-4 text-mono text-gray-500">JM-MGL-09</td>
                            <td class="p-4">Minyak Goreng Filma 2L</td>
                            <td class="p-4">Rp 34.000</td>
                            <td class="p-4 text-center"><span class="px-2.5 py-1 bg-red-100 text-red-800 rounded-md font-bold text-xs">5 Pcs</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

    </main>

    <footer class="bg-white border-t mt-12 py-6 text-center text-xs text-gray-400">
        <p>© 2026 Jayusman Mart Enterprise System. Hak Cipta Dilindungi Undang-Undang.</p>
    </footer>

</body>
</html>