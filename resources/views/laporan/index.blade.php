<x-layout>
    <x-slot:title>Laporan Keuangan</x-slot:title>

    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Analisis Penjualan</h1>
            <p class="text-sm text-slate-500">Rekapitulasi pendapatan Umbrella Market</p>
        </div>
        <div class="flex gap-2">
            <x-button variant="outline" class="border-slate-300">
             Filter Periode
            </x-button>
            <x-button variant="success" class="bg-lime-500 hover:bg-lime-600 border-none">
                Export .XLSX
            </x-button>
        </div>
    </div>

    <x-table>
        <x-slot:thead>
            <th class="p-4">Tanggal</th>
            <th class="p-4">Keterangan Transaksi</th>
            <th class="p-4">Lokasi Cabang</th>
            <th class="p-4 text-right">Nominal (IDR)</th>
        </x-slot:thead>

        <x-slot:tbody>
            <tr class="hover:bg-slate-50 transition">
                <td class="p-4 text-slate-600">10 April 2026</td>
                <td class="p-4 font-medium text-slate-700">Penjualan Shift Pagi - Kasir Asep</td>
                <td class="p-4 text-slate-600 ">JOGLO</td>
                <td class="p-4 text-right font-bold text-slate-800">2.450.000</td>
            </tr>
            <tr class="hover:bg-slate-50 transition border-t">
                <td class="p-4 text-slate-600">10 April 2026</td>
                <td class="p-4 font-medium text-slate-700">Penjualan Shift Sore - Kasir Siti</td>
                <td class="p-4 text-slate-600">CIRANJANG</td>
                <td class="p-4 text-right font-bold text-slate-800">1.890.000</td>
            </tr>
            <tr class="hover:bg-slate-50 transition border-t">
                <td class="p-4 text-slate-600">09 April 2026</td>
                <td class="p-4 font-medium text-slate-700">Grosir Sembako - Toko Jaya</td>
                <td class="p-4 text-slate-600">CIPANAS</td>
                <td class="p-4 text-right font-bold text-slate-800">5.600.000</td>
            </tr>
        </x-slot:tbody>
    </x-table>
</x-layout>