<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pengaturan Profil Kost') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl p-8 border border-gray-100">
                
                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-50 text-green-700 rounded-xl border border-green-200 font-bold text-sm flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('kost.profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 gap-8">
                        
                        <div>
                            <label class="block text-xs font-black text-indigo-500 uppercase tracking-widest mb-2">Nama Bisnis Kost</label>
                            <input type="text" name="name" value="{{ old('name', $profile->name) }}" required
                                   class="w-full border-gray-200 rounded-xl shadow-sm focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-black text-indigo-500 uppercase tracking-widest mb-2">Nomor WhatsApp Pemilik</label>
                                <input type="text" name="phone" value="{{ old('phone', $profile->phone) }}" required
                                       class="w-full border-gray-200 rounded-xl shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-black text-indigo-500 uppercase tracking-widest mb-2">Lokasi / Alamat</label>
                                <input type="text" name="address" value="{{ old('address', $profile->address) }}" required
                                       class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-indigo-500">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-black text-indigo-500 uppercase tracking-widest mb-2">Aturan & Ketentuan Kost</label>
                            <textarea name="rules" rows="5" 
                                      class="w-full border-gray-200 rounded-xl shadow-sm focus:ring-indigo-500 focus:border-indigo-500" 
                                      placeholder="Contoh: &#10;1. Tamu dilarang menginap tanpa izin&#10;2. Jam malam pukul 23.00">{{ old('rules', $profile->rules) }}</textarea>
                        </div>
                    </div>

                    <div class="mt-10 pt-6 border-t border-gray-50 flex justify-end">
                        <button type="submit" class="bg-indigo-600 text-white px-12 py-4 rounded-xl font-black hover:bg-indigo-700 shadow-xl shadow-indigo-100 transition-all active:scale-95 transform">
                            UPDATE IDENTITAS KOST
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>