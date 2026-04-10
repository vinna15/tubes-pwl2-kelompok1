<x-layout>
    <x-slot:title>Dashboard</x-slot:title>

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Dashboard</h1>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <x-card title="Total Penjualan" value="Rp 16.000.000" desc="Total hari ini dari 5 cabang" />
        <x-card title="Stok Kritis" value="6 Produk" desc="Perlu restock segera" />
        <x-card title="Pegawai Aktif" value="36 Orang" desc="Shift pagi & siang" />
        <x-card title="Cabang Teraktif" value="Cabang Cianjur" desc="Transaksi tertinggi hari ini" />
    </div>

    <x-table>
        <x-slot:thead>
            <th class="px-6 py-3">ID Pegawai</th>
            <th class="px-6 py-3">Nama</th>
            <th class="px-6 py-3">Status</th>
        </x-slot:thead>

        <x-slot:tbody>
            <tr>
                <td class="px-6 py-4 border-none">5520123039</td>
                <td class="px-6 py-4 border-none">Vinna Laila Luqiana</td>
                <td class="px-6 py-4 border-none">
                    <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">Aktif</span>
                </td>
            </tr>
            <tr>
                <td class="px-6 py-4">5520123023</td>
                <td class="px-6 py-4">Moch Riyadhi Nur Fauzy</td>
                <td class="px-6 py-4">
                    <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">Aktif</span>
                </td>
            </tr>
            <tr>
                <td class="px-6 py-4">5520123006</td>
                <td class="px-6 py-4">Ade Samsuri</td>
                <td class="px-6 py-4">
                    <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">Aktif</span>
                </td>
            </tr>
        </x-slot:tbody>
    </x-table>

</x-layout>
