<x-layout>
    <x-slot:title>Kelola Pegawai</x-slot:title>

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Manajemen Staf Umbrella</h1>
        <x-button variant="primary" class="bg-slate-800 hover:bg-slate-900 border-none">
            Tambah Pegawai Baru
        </x-button>
    </div>

    <x-table>
        <x-slot:thead>
            <th class="p-4">NIP</th>
            <th class="p-4">Nama Pegawai</th>
            <th class="p-4">Jabatan</th>
            <th class="p-4">Penempatan</th>
            <th class="p-4 text-center">Status</th>
            <th class="p-4 text-center">Aksi</th>
        </x-slot:thead>

        <x-slot:tbody>
            <tr class="hover:bg-slate-50 transition duration-150">
                <td class="p-4 text-slate-500 font-mono text-xs">2026.01.001</td>
                <td class="p-4">
                    <div class="font-bold text-slate-700">Asep Setiawan</div>
                    <div class="text-xs text-slate-400">asep.umb@email.com</div>
                </td>
                <td class="p-4 text-slate-600">MANAGER</td>
                <td class="p-4 text-slate-600">Cianjur - Joglo</td>
                <td class="p-4 text-center">
                    <span class="px-2 py-0.5 bg-green-100 text-green-700 rounded-full text-[10px] font-bold">AKTIF</span>
                </td>
                <td class="p-4 text-center space-x-1">
                    <x-button variant="outline" class="text-[10px] py-1">Profil</x-button>
                    <x-button variant="danger" class="text-[10px] py-1">Mutasi</x-button>
                </td>
            </tr>

            <tr class="hover:bg-slate-50 transition duration-150 border-t">
                <td class="p-4 text-slate-500 font-mono text-xs">2026.02.045</td>
                <td class="p-4">
                    <div class="font-bold text-slate-700">Siti Maemunah</div>
                    <div class="text-xs text-slate-400">siti.maem@email.com</div>
                </td>
                <td class="p-4 text-slate-600">KASIR</td>
                <td class="p-4 text-slate-600">Ciranjang</td>
                <td class="p-4 text-center">
                    <span class="px-2 py-0.5 bg-green-100 text-green-700 rounded-full text-[10px] font-bold">AKTIF</span>
                </td>
                <td class="p-4 text-center space-x-1">
                    <x-button variant="outline" class="text-[10px] py-1">Profil</x-button>
                    <x-button variant="danger" class="text-[10px] py-1">Mutasi</x-button>
                </td>
            </tr>
        </x-slot:tbody>
    </x-table>
</x-layout>