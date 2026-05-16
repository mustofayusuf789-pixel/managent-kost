<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Kamar Kost') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8 border border-gray-100">
                
                <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-8">
                    <div class="w-full md:w-1/3">
                        <h3 class="text-lg font-black text-gray-700 uppercase tracking-tighter">Daftar Kamar Kost</h3>
                        <p class="text-xs text-gray-400">Kelola ketersediaan dan penghuni kamar</p>
                    </div>
                    
                    <div class="flex-1 max-w-md w-full">
                        <form action="{{ route('rooms.index') }}" method="GET" class="relative group">
                            <input type="text" name="search" value="{{ request('search') }}" 
                                   placeholder="Cari No. Kamar atau Nama Penghuni..." 
                                   class="w-full pl-10 pr-4 py-2.5 border-gray-200 rounded-2xl text-sm focus:border-indigo-500 focus:ring-indigo-500 transition-all shadow-sm">
                            <div class="absolute left-3 top-3 text-gray-400 group-focus-within:text-indigo-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                        </form>
                    </div>

                    <a href="{{ route('rooms.create') }}" class="bg-indigo-600 text-white px-8 py-2.5 rounded-2xl font-bold shadow-lg shadow-indigo-100 hover:bg-indigo-700 hover:-translate-y-0.5 transition-all">
                        + Tambah Kamar
                    </a>
                </div>

                <div class="flex items-center gap-3 mb-8 pb-4 border-b border-gray-50 overflow-x-auto">
                    <span class="text-xs font-bold text-gray-400 uppercase mr-2">Filter:</span>
                    <a href="{{ route('rooms.index') }}" 
                       class="px-5 py-2 {{ !request('status') ? 'bg-indigo-600 text-white shadow-md' : 'bg-gray-50 text-gray-500 hover:bg-gray-100' }} rounded-xl text-sm font-bold transition-all">
                       Semua
                    </a>
                    <a href="{{ route('rooms.index', ['status' => 'Tersedia']) }}" 
                       class="px-5 py-2 {{ request('status') == 'Tersedia' ? 'bg-green-500 text-white shadow-md' : 'bg-gray-50 text-gray-500 hover:bg-gray-100' }} rounded-xl text-sm font-bold transition-all">
                       Kosong
                    </a>
                    <a href="{{ route('rooms.index', ['status' => 'Terisi']) }}" 
                       class="px-5 py-2 {{ request('status') == 'Terisi' ? 'bg-red-500 text-white shadow-md' : 'bg-gray-50 text-gray-500 hover:bg-gray-100' }} rounded-xl text-sm font-bold transition-all">
                       Terisi
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-xs font-black text-gray-400 uppercase tracking-widest border-b border-gray-50">
                                <th class="pb-4 pl-4">No. Kamar</th>
                                <th class="pb-4">Penghuni</th>
                                <th class="pb-4 text-center">Harga / Bulan</th>
                                <th class="pb-4 text-center">Status</th>
                                <th class="pb-4 text-right pr-4">Opsi Manajemen</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse ($rooms as $room)
                            <tr class="group hover:bg-gray-50/50 transition-colors">
                                <td class="py-5 pl-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-lg flex items-center justify-center font-black text-lg">
                                            {{ $room->room_number }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-gray-700 leading-none">Kamar {{ $room->room_number }}</p>
                                            <p class="text-[10px] text-gray-400 uppercase mt-1">{{ $room->type }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-5">
                                    @if($room->status == 'Terisi')
                                        <div class="flex flex-col">
                                            <span class="font-bold text-gray-700">{{ $room->tenant_name }}</span>
                                            <span class="text-[10px] text-green-500 font-medium">Penghuni Aktif</span>
                                        </div>
                                    @else
                                        <span class="italic text-gray-300 font-medium tracking-tight">Siap Disewakan</span>
                                    @endif
                                </td>
                                <td class="py-5 text-center font-bold text-gray-700">
                                    Rp {{ number_format($room->price, 0, ',', '.') }}
                                </td>
                                <td class="py-5 text-center">
                                    @if($room->status == 'Terisi')
                                        <span class="px-4 py-1.5 bg-red-50 text-red-500 text-[10px] font-black uppercase rounded-lg border border-red-100 shadow-sm">Penuh</span>
                                    @else
                                        <span class="px-4 py-1.5 bg-green-50 text-green-500 text-[10px] font-black uppercase rounded-lg border border-green-100 shadow-sm">Kosong</span>
                                    @endif
                                </td>
                                <td class="py-5 text-right pr-4">
                                    <div class="flex justify-end gap-3 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <a href="{{ route('rooms.edit', $room->id) }}" class="p-2 bg-yellow-50 text-yellow-600 rounded-lg hover:bg-yellow-100 transition-all shadow-sm">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                        
                                        <form action="{{ route('rooms.destroy', $room->id) }}" method="POST" id="delete-form-{{ $room->id }}" class="inline">
                                            @csrf 
                                            @method('DELETE')
                                            <button type="button" onclick="confirmDelete(event, {{ $room->id }})" class="p-2 bg-red-50 text-red-500 rounded-lg hover:bg-red-100 transition-all shadow-sm">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="py-20 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 9.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <p class="text-gray-400 font-bold italic">Waduh, data kamar tidak ditemukan nih, Mustofa!</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    <script>
        function confirmDelete(event, id) {
            event.preventDefault();
            
            Swal.fire({
                title: 'Yakin mau hapus?',
                text: "Data kamar ini bakal hilang selamanya dari database!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#4f46e5', // Warna Indigo biar matching
                cancelButtonColor: '#ef4444',
                confirmButtonText: 'Ya, Hapus Saja!',
                cancelButtonText: 'Jangan, Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
</x-app-layout>