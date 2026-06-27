<div x-cloak x-show="showSidebar" class="fixed inset-0 bg-black bg-opacity-50 z-30 md:hidden" @click="showSidebar = false"></div>

<aside x-cloak :class="showSidebar ? 'translate-x-0' : '-translate-x-full'" class="fixed left-0 top-0 bottom-0 w-64 bg-indigo-900 text-white transform md:translate-x-0 transition-transform duration-200 z-40 overflow-y-auto">
    <div class="px-6 py-5 flex items-center gap-3">
        <div class="w-10 h-10 bg-white bg-opacity-10 rounded-full flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 14l9-5-9-5-9 5 9 5z"/></svg>
        </div>
        <div>
            <div class="text-white font-bold text-xl">SIAKAD</div>
            <div class="text-indigo-300 text-xs">Universitas</div>
        </div>
    </div>

    <nav class="px-3 py-4 flex-1 mt-2">
        @php $role = strtolower(auth()->user()->role ?? 'guest'); @endphp

        @if($role === 'admin')
            <p class="text-indigo-400 text-xs font-semibold uppercase tracking-widest px-3 mb-2">Menu Utama</p>

            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium mb-1 {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white' : 'text-indigo-200 hover:bg-indigo-800 hover:text-white' }} transition-colors duration-150">
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h6v6H4zM14 6h6v6h-6zM4 16h6v2H4zM14 16h6v2h-6z"/></svg>
                Dashboard
            </a>

            <a href="{{ route('admin.dosen.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium mb-1 {{ request()->routeIs('admin.dosen.*') ? 'bg-indigo-600 text-white' : 'text-indigo-200 hover:bg-indigo-800 hover:text-white' }} transition-colors duration-150">
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/></svg>
                Data Dosen
            </a>

            <a href="{{ route('admin.mahasiswa.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium mb-1 {{ request()->routeIs('admin.mahasiswa.*') ? 'bg-indigo-600 text-white' : 'text-indigo-200 hover:bg-indigo-800 hover:text-white' }} transition-colors duration-150">
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m0 0a4 4 0 100-8 4 4 0 000 8z"/></svg>
                Data Mahasiswa
            </a>

            <a href="{{ route('admin.matakuliah.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium mb-1 {{ request()->routeIs('admin.matakuliah.*') ? 'bg-indigo-600 text-white' : 'text-indigo-200 hover:bg-indigo-800 hover:text-white' }} transition-colors duration-150">
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6l8 4-8 4-8-4 8-4z"/></svg>
                Mata Kuliah
            </a>

            <a href="{{ route('admin.jadwal.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium mb-1 {{ request()->routeIs('admin.jadwal.*') ? 'bg-indigo-600 text-white' : 'text-indigo-200 hover:bg-indigo-800 hover:text-white' }} transition-colors duration-150">
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M3 11h18M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Jadwal
            </a>

            <a href="{{ route('admin.krs.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium mb-1 {{ request()->routeIs('admin.krs.*') ? 'bg-indigo-600 text-white' : 'text-indigo-200 hover:bg-indigo-800 hover:text-white' }} transition-colors duration-150">
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m2 0a2 2 0 100-4H7a2 2 0 100 4m0 8h10a2 2 0 002-2V7"/></svg>
                KRS Mahasiswa
            </a>

            <p class="text-indigo-400 text-xs font-semibold uppercase tracking-widest px-3 mt-6 mb-2">Lainnya</p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-indigo-200 hover:bg-indigo-800 hover:text-white">
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7"/></svg>
                    Logout
                </button>
            </form>
        @elseif($role === 'mahasiswa')
            <p class="text-indigo-400 text-xs font-semibold uppercase tracking-widest px-3 mb-2">Menu Utama</p>
            <a href="{{ route('mahasiswa.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium mb-1 {{ request()->routeIs('mahasiswa.dashboard') ? 'bg-indigo-600 text-white' : 'text-indigo-200 hover:bg-indigo-800 hover:text-white' }} transition-colors duration-150">
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h6v6H4zM14 6h6v6h-6zM4 16h6v2H4zM14 16h6v2h-6z"/></svg>
                Dashboard
            </a>
            <a href="{{ route('mahasiswa.jadwal.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium mb-1 {{ request()->routeIs('mahasiswa.jadwal.*') ? 'bg-indigo-600 text-white' : 'text-indigo-200 hover:bg-indigo-800 hover:text-white' }} transition-colors duration-150">
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M3 11h18M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Jadwal
            </a>
            <a href="{{ route('mahasiswa.krs.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium mb-1 {{ request()->routeIs('mahasiswa.krs.*') ? 'bg-indigo-600 text-white' : 'text-indigo-200 hover:bg-indigo-800 hover:text-white' }} transition-colors duration-150">
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m2 0a2 2 0 100-4H7a2 2 0 100 4m0 8h10a2 2 0 002-2V7"/></svg>
                KRS Saya
            </a>

            <p class="text-indigo-400 text-xs font-semibold uppercase tracking-widest px-3 mt-6 mb-2">Lainnya</p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-indigo-200 hover:bg-indigo-800 hover:text-white">
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7"/></svg>
                    Logout
                </button>
            </form>
        @else
            <p class="text-indigo-300 text-sm px-3">Silakan login untuk melihat menu.</p>
        @endif
    </nav>

    <div class="px-3 py-4 border-t border-indigo-800 absolute bottom-0 w-full">
        <div class="flex items-center gap-3">
            @php
                $name = auth()->user()->name ?? 'Guest';
                $initials = collect(explode(' ', $name))->map(fn($p)=>substr($p,0,1))->take(2)->join('');
            @endphp
            <div class="w-9 h-9 rounded-full bg-indigo-600 flex items-center justify-center text-white font-semibold">{{ $initials }}</div>
            <div class="truncate">
                <div class="text-white text-sm font-medium truncate">{{ $name }}</div>
                <div class="text-indigo-300 text-xs">{{ strtolower(auth()->user()->role ?? '') }}</div>
            </div>
        </div>
    </div>
</aside>
