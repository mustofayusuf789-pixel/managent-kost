<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ringkasan Manajemen Kost') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-indigo-500">
                    <div class="flex items-center">
                        <div class="flex-1">
                            <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Kamar</div>
                            <div class="text-3xl font-extrabold text-gray-800">{{ $stats['total_rooms'] }}</div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-green-500">
                    <div class="flex items-center">
                        <div class="flex-1">
                            <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Kamar Kosong</div>
                            <div class="text-3xl font-extrabold text-green-600">{{ $stats['available_rooms'] }}</div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-red-500">
                    <div class="flex items-center">
                        <div class="flex-1">
                            <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Kamar Terisi</div>
                            <div class="text-3xl font-extrabold text-red-600">{{ $stats['occupied_rooms'] }}</div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-yellow-500">
                    <div class="flex items-center">
                        <div class="flex-1">
                            <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Omzet Terisi</div>
                            <div class="text-lg font-extrabold text-gray-800">Rp {{ number_format($stats['total_income'], 0, ',', '.') }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8 border border-gray-100">
                <div class="md:flex md:items-center md:justify-between">
                    <div class="flex-1 min-w-0">
                        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
                            Halo, {{ Auth::user()->name }}! 👋
                        </h2>
                        <div class="mt-1 flex flex-col sm:flex-row sm:flex-wrap sm:mt-0 sm:space-x-6">
                            <div class="mt-2 flex items-center text-sm text-gray-500">
                                Status sistem: <span class="ml-1 text-green-600 font-bold underline">Online & Aktif</span>
                            </div>
                        </div>
                        <p class="mt-4 text-gray-600 max-w-2xl">
                            Semua data statistik di atas diambil secara real-time dari database. Kamu bisa mulai mengelola kamar atau mengecek laporan terbaru melalui menu navigasi.
                        </p>
                    </div>
                    <div class="mt-5 flex lg:mt-0 lg:ml-4">
                        <a href="{{ route('rooms.index') }}" class="inline-flex items-center px-6 py-3 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 transition-all transform hover:scale-105">
                            Kelola Kamar Kost
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>