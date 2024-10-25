<!-- Desktop Header -->
<header class="items-center hidden w-full px-6 py-2 bg-white sm:flex">
    <div class="w-1/2"></div>
    <div x-data="{ isOpen: false }" class="relative flex justify-end w-1/2">
        <button @click="isOpen = !isOpen" class="relative z-10 w-12 h-12 overflow-hidden border-4 border-gray-400 rounded-full hover:border-gray-300 focus:border-gray-300 focus:outline-none">
            <img src="{{ asset('assets/img/profile.jpg') }}" alt="Profile Image">
        </button>
    
        <!-- Button to close the dropdown by clicking outside -->
        <button x-show="isOpen" @click="isOpen = false" class="fixed inset-0 w-full h-full cursor-default"></button>
    
        <!-- Dropdown menu -->
        <div x-show="isOpen" class="absolute z-10 w-32 py-2 mt-16 bg-white rounded-lg shadow-lg">
            <a href="#" class="block px-4 py-2 account-link hover:text-white">Account</a>
            <a href="#" class="block px-4 py-2 account-link hover:text-white">Support</a>
            
            <!-- Sign Out button with confirmation alert -->
            <a href="{{ route('sign.out') }}" 
                @click.prevent="if (confirm('Are you sure you want to log out?')) { window.location.href = '{{ route('sign.out') }}' }" 
                class="block px-4 py-2 account-link hover:text-white">
                Sign Out
            </a>
        </div>
    </div>    
</header>

<!-- Mobile Header & Nav -->
<header x-data="{ isOpen: false }" class="w-full px-6 py-5 bg-sidebar sm:hidden">
    <div class="flex items-center justify-between">
        <a href="index.html" class="text-3xl font-semibold text-white uppercase hover:text-gray-300">Admin</a>
        <button @click="isOpen = !isOpen" class="text-3xl text-white focus:outline-none">
            <i x-show="!isOpen" class="fas fa-bars"></i>
            <i x-show="isOpen" class="fas fa-times"></i>
        </button>
    </div>

    {{-- Drodown nav --}}
    <nav :class="isOpen ? 'flex': 'hidden'" class="flex flex-col pt-4">
        <x-headerLink href="{{ route('admin.view') }}" :active="request()->is('/')"><i class="mr-3 fas fa-tachometer-alt"></i>Dashboard</x-headerLink>
        @if (auth()->user()->isAdmin())
        <x-headerLink href="{{ route('user.view') }}" :active="request()->is('user')"><i class="mr-3 fas fa-user"></i>User</x-headerLink>
        <x-headerLink href="{{ route('penduduk.view') }}" :active="request()->is('penduduk')"><i class="mr-3 fas fa-table"></i>Dataset</x-headerLink>
        @endif
        <x-headerLink href="{{ route('estimasi.view') }}" :active="request()->is('estimasi')"><i class="mr-3 fas fa-calendar"></i>Estimasi</x-headerLink>
    </nav>
</header>