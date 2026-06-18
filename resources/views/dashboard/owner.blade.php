<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Utama - Bapak Jayusman') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <p class="text-sm text-gray-500 uppercase font-bold">Total Cabang Minimarket</p>
                    <p class="text-3xl font-semibold">{{ $total_cabang }} Cabang</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <p class="text-sm text-gray-500 uppercase font-bold">Total Pendapatan Global</p>
                    <p class="text-3xl font-semibold text-green-600">Rp {{ number_format($total_pendapatan, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-red-600 mb-4">⚠️ Laporan Stok Kritis (Deteksi Potensi Manipulasi Toko)</h3>
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="p-3 border">Nama Cabang</th>
                            <th class="p-3 border">Nama Barang</th>
                            <th class="p-3 border text-center">Sisa Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stok_kritis as $stok)
                        <tr>
                            <td class="p-3 border">{{ $stok->nama_toko }}</td>
                            <td class="p-3 border">{{ $stok->nama_barang }}</td>
                            <td class="p-3 border text-center text-red-600 font-bold">{{ $stok->stok }} pcs</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="p-3 border text-center text-gray-500">Semua stok di semua cabang terpantau aman.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>