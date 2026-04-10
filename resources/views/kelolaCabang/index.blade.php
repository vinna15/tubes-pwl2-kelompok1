<x-layout>
    <x-slot:title>Kelola Cabang</x-slot:title>

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Manajemen Cabang Cianjur</h1>
        <x-button variant="primary" class="bg-slate-800 hover:bg-slate-900 border-none">Tambah Cabang</x-button>
    </div>

    <x-table>
        <x-slot:thead>
            <th class="p-4">Kode</th>
            <th class="p-4">Nama Cabang</th>
            <th class="p-4">Alamat</th>
            <th class="p-4 text-center">Aksi</th>
        </x-slot:thead>

        <x-slot:tbody>
            <tr class="hover:bg-slate-50 transition duration-150">
                <td class="p-4 font-semibold text-slate-600">CJR-01</td>
                <td class="p-4 font-medium">Umbrella Market - Joglo</td>
                <td class="p-4 text-slate-600">Jl. Siliwangi No. 45, Joglo, Cianjur</td>
                <td class="p-4 text-center space-x-1">
                    <x-button variant="outline" class="text-[10px] uppercase tracking-wider">Edit</x-button>
                    <x-button variant="danger" class="text-[10px] uppercase tracking-wider">Hapus</x-button>
                </td>
            </tr>

            <tr class="hover:bg-slate-50 transition duration-150 border-t">
                <td class="p-4 font-semibold text-slate-600">CJR-02</td>
                <td class="p-4 font-medium">Umbrella Market - Ciranjang</td>
                <td class="p-4 text-slate-600">Jl. Raya Bandung-Cianjur KM 12, Ciranjang</td>
                <td class="p-4 text-center space-x-1">
                    <x-button variant="outline" class="text-[10px] uppercase tracking-wider">Edit</x-button>
                    <x-button variant="danger" class="text-[10px] uppercase tracking-wider">Hapus</x-button>
                </td>
            </tr>

            <tr class="hover:bg-slate-50 transition duration-150 border-t">
                <td class="p-4 font-semibold text-slate-600">CJR-03</td>
                <td class="p-4 font-medium">Umbrella Market - Cipanas</td>
                <td class="p-4 text-slate-600">Jl. Raya Cipanas No. 102, Sindanglaya</td>
                <td class="p-4 text-center space-x-1">
                    <x-button variant="outline" class="text-[10px] uppercase tracking-wider">Edit</x-button>
                    <x-button variant="danger" class="text-[10px] uppercase tracking-wider">Hapus</x-button>
                </td>
            </tr>
        </x-slot:tbody>
    </x-table>
</x-layout>