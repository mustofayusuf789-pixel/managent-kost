<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center font-black text-indigo-600 text-xl">
                    {{ \App\Models\KostProfile::first()->name ?? 'KOST' }}
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    <x-nav-link :href="route('kost.profile.edit')" :active="request()->routeIs('kost.profile.edit')">
                        {{ __('Profil Kost') }}
                    </x-nav-link>

                    <x-nav-link :href="route('rooms.index')" :active="request()->routeIs('rooms.index')">
                        {{ __('Manajemen Kamar') }}
                    </x-nav-link>
                </div>
            </div>
            
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                </div>
        </div>
    </div>
</nav>