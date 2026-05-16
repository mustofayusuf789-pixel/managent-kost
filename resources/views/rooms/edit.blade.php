<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Data Kamar: ') }} #{{ $room->room_number }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8 border border-gray-100">
                
                <form action="{{ route('rooms.update', $room->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 gap-6">
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Nomor Kamar</label>
                            <input type="text" name="room_number" value="{{ old('room_number', $room->room_number) }}" required
                                   class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-indigo-500 focus:border-indigo-500 font-bold">
                            @error('room_number') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Tipe Kamar</label>
                                <select name="type" class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="Regular" {{ $room->type == 'Regular' ? 'selected' : '' }}>Regular</option>
                                    <option value="VIP" {{ $room->type == 'VIP' ? 'selected' : '' }}>VIP</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Status</label>
                                <select name="status" class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="Tersedia" {{ $room->status == 'Tersedia' ? 'selected' : '' }}>Kosong (Tersedia)</option>
                                    <option value="Terisi" {{ $room->status == 'Terisi' ? 'selected' : '' }}>Terisi</option>
                                </select>
                            </div>
                        </div>

                        <div class="p-4 bg-indigo-50/50 rounded-xl border border-indigo-100">
                            <label class="block text-sm font-bold text-indigo-700 mb-2 uppercase tracking-wide">Nama Penghuni</label>
                            <input type="text" name="tenant_name" value="{{ old('tenant_name', $room->tenant_name) }}" 
                                   placeholder="Masukkan nama lengkap penghuni..."
                                   class="w-full border-indigo-200 rounded-xl shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <p class="text-[10px] text-indigo-400 mt-2 italic">* Kosongkan jika kamar berstatus Kosong</p>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">Harga Sewa (Rp)</label>
                            <input type="number" name="price" value="{{ old('price', $room->price) }}" required
                                   class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-indigo-500 focus:border-indigo-500 font-mono font-bold">
                        </div>
                    </div>

                    <div class="mt-10 flex items-center justify-end gap-4 border-t pt-6">
                        <a href="{{ route('rooms.index') }}" class="text-sm font-bold text-gray-400 hover:text-gray-600 transition">
                            BATAL
                        </a>
                        <button type="submit" class="bg-indigo-600 text-white px-10 py-3 rounded-xl font-bold hover:bg-indigo-700 shadow-lg shadow-indigo-100 transition transform hover:scale-105">
                            UPDATE DATA
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>