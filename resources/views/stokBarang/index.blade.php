<x-layout>
    <x-slot:title>Stok Barang</x-slot:title>

    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Inventaris Produk</h1>
            <p class="text-sm text-slate-500">Monitoring ketersediaan stok Umbrella Market</p>
        </div>
        <div class="flex gap-2">
            <x-button variant="outline" class="border-slate-300">Cetak Label</x-button>
            <x-button variant="primary" class="bg-slate-800 hover:bg-slate-900 border-none">
                 Tambah Produk
            </x-button>
        </div>
    </div>

    <x-table>
        <x-slot:thead>
            <th class="p-4">SKU</th>
            <th class="p-4">Nama Produk</th>
            <th class="p-4">Kategori</th>
            <th class="p-4 text-center">Stok</th>
            <th class="p-4 text-center">Status</th>
            <th class="p-4 text-center">Aksi</th>
        </x-slot:thead>

        <x-slot:tbody>
            <tr class="hover:bg-slate-50 transition border-t border-slate-100">
                <td class="p-4 font-mono text-xs text-slate-500">UMB-FNB-001</td>
                <td class="p-4 font-medium text-slate-700">Minyak Goreng Sawit 2L</td>
                <td class="p-4 text-slate-600">Sembako</td>
                <td class="p-4 text-center">45 Pcs</td>
                <td class="p-4 text-center">
                    <span class="px-2 py-0.5 bg-green-100 text-green-700 rounded-full text-[10px] font-bold">TERSEDIA</span>
                </td>
                <td class="p-4 text-center">
                    <x-button variant="outline" class="text-[10px] py-1">Update</x-button>
                </td>
            </tr>

            <tr class="hover:bg-slate-50 transition border-t border-slate-100">
                <td class="p-4 font-mono text-xs text-slate-500">UMB-FNB-012</td>
                <td class="p-4 font-medium text-slate-700">Beras Cianjur Pandan Wangi 5kg</td>
                <td class="p-4 text-slate-600">Sembako</td>
                <td class="p-4 text-center text-orange-600 font-bold">8 Pcs</td>
                <td class="p-4 text-center">
                    <span class="px-2 py-0.5 bg-orange-100 text-orange-700 rounded-full text-[10px] font-bold">STOK TIPIS</span>
                </td>
                <td class="p-4 text-center">
                    <x-button variant="outline" class="text-[10px] py-1">Update</x-button>
                </td>
            </tr>

            <tr class="hover:bg-slate-50 transition border-t border-slate-100">
                <td class="p-4 font-mono text-xs text-slate-500">UMB-CLN-005</td>
                <td class="p-4 font-medium text-slate-700">Sabun Cuci Piring 800ml</td>
                <td class="p-4 text-slate-600">Kebutuhan Rumah</td>
                <td class="p-4 text-center text-red-600 font-bold">0 Pcs</td>
                <td class="p-4 text-center">
                    <span class="px-2 py-0.5 bg-red-100 text-red-700 rounded-full text-[10px] font-bold">HABIS</span>
                </td>
                <td class="p-4 text-center">
                    <x-button variant="success" class="bg-lime-500 hover:bg-lime-600 text-[10px] py-1">Restock</x-button>
                </td>
            </tr>
        </x-slot:tbody>
    </x-table>
</x-layout>