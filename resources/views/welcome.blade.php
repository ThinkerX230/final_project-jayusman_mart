<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jayusman Mart - Sistem Manajemen Multi-Cabang Terpusat</title>
    <!-- Menggunakan CDN Tailwind CSS resmi biar instan dan ringan -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 antialiased font-sans">

    <!-- NAVBAR UTAMA -->
    <nav class="bg-white shadow-sm border-b sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center space-x-2">
                    <span class="text-2xl">🏪</span>
                    <span class="font-extrabold text-xl tracking-tight text-indigo-600">JAYUSMAN <span class="text-gray-900">MART</span></span>
                </div>
                
                <div class="flex items-center space-x-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-lg transition shadow-sm">
                                Masuk ke Dashboard 📊
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-lg transition shadow-sm">
                                Login Pegawai Ke Sistem →
                            </a>
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <header class="bg-white py-16 sm:py-24 border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="px-3 py-1 bg-indigo-100 text-indigo-800 rounded-full text-xs font-extrabold uppercase tracking-wider">Enterprise Solution</span>
            <h1 class="mt-4 text-4xl sm:text-5xl font-black text-gray-900 tracking-tight max-w-3xl mx-auto leading-tight">
                Sistem Informasi Manajemen Terpusat <span class="text-indigo-600">Multi-Cabang</span>
            </h1>
            <p class="mt-6 text-lg text-gray-600 max-w-2xl mx-auto leading-relaxed">
                Solusi digital enkapsulasi data transaksi real-time dan monitoring inventaris stok untuk seluruh 5 jaringan cabang ritel minimarket milik Bapak Jayusman.
            </p>
            <div class="mt-10 flex justify-center gap-4">
                <a href="{{ route('login') }}" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl transition shadow-md hover:shadow-lg text-md">
                    Mulai Monitoring Sekarang
                </a>
                <a href="#fitur" class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold rounded-xl transition text-md">
                    Pelajari Fitur Sistem
                </a>
            </div>
        </div>
    </header>

    <!-- STATUS RINGKASAN CABANG (FITUR KHUSUS DATA JAYUSMAN) -->
    <section id="fitur" class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-12">
            <h2 class="text-3xl font-extrabold text-gray-900">Struktur Otoritas & Integrasi Sistem</h2>
            <p class="text-gray-500 mt-2">Sistem ini mengadopsi struktur biokrasi internal minimarket untuk mengamankan akurasi data dari potensi manipulasi luar.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Kartu 1 -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border hover:shadow-md transition">
                <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center text-2xl mb-4">👑</div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Akses Pemilik (Owner)</h3>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Bapak Jayusman dapat meninjau total omset pendapatan global, performa tiap cabang, serta memantau alarm peringatan dini stok kritis secara terpusat dari satu domain.
                </p>
            </div>

            <!-- Kartu 2 -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border hover:shadow-md transition">
                <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center text-2xl mb-4">📊</div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Otoritas Manajer & SPV</h3>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Manajer Cabang memegang hak penuh untuk melakukan pencetakan dokumen nota stok dan transaksi berdasarkan filter tanggal berkala untuk pengawasan berkas akuntansi.
                </p>
            </div>

            <!-- Kartu 3 -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border hover:shadow-md transition">
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center text-2xl mb-4">🔐</div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Keamanan Kasir & Gudang</h3>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Pembatasan ketat (RBAC) di mana petugas kasir fokus pada entri penjualan, sedangkan staf gudang mengawasi keluar masuk logistik barang secara real-time.
                </p>
            </div>
        </div>
    </section>

    <!-- FOOTER KELOMPOK -->
    <footer class="bg-white border-t mt-12 py-8 text-center text-sm text-gray-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="font-semibold text-gray-700">© 2026 Jayusman Mart Tech Team.</p>
            <p class="mt-1 text-xs text-gray-400 text-center">Dikembangkan untuk memenuhi Tugas Besar Studi Kasus Pemrograman Web Terintegrasi.</p>
        </div>
    </footer>

</body>
</html>