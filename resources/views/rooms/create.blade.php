<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Kamar Baru</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                <form action="{{ route('rooms.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase">Nomor Kamar</label>
                            <input type="text" name="room_number" value="{{ old('room_number') }}" required
                                   class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 font-bold">
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2 uppercase">Tipe</label>
                                <select name="type" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500">
                                    <option value="Regular">Regular</option>
                                    <option value="VIP">VIP</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2 uppercase">Status</label>
                                <select name="status" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500">
                                    <option value="Tersedia">Kosong</option>
                                    <option value="Terisi">Terisi</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase text-indigo-600">Nama Penghuni</label>
                            <input type="text" name="tenant_name" value="{{ old('tenant_name') }}" 
                                   placeholder="Contoh: Mustofa Yusuf (Kosongkan jika belum ada)"
                                   class="w-full border-indigo-300 rounded-lg shadow-sm focus:ring-indigo-500 bg-indigo-50/30">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2 uppercase">Harga Per Bulan</label>
                            <input type="number" name="price" value="{{ old('price') }}" required
                                   class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 font-mono">
                        </div>
                    </div>

                    <div class="mt-8 flex items-center justify-end border-t pt-6">
                        <a href="{{ route('rooms.index') }}" class="text-gray-500 font-bold mr-6">BATAL</a>
                        <button type="submit" class="bg-indigo-600 text-white px-8 py-2.5 rounded-lg font-bold hover:bg-indigo-700 shadow-lg">
                            SIMPAN KAMAR
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>