<header class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between md:ml-64">
    <div>
        <div class="flex items-center gap-3">
            <button @click="showSidebar = !showSidebar" class="md:hidden inline-flex items-center justify-center p-2 rounded-md text-gray-600 hover:bg-gray-100">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M3 5h14a1 1 0 010 2H3a1 1 0 010-2zm0 4h14a1 1 0 010 2H3a1 1 0 010-2zm0 4h14a1 1 0 010 2H3a1 1 0 010-2z" clip-rule="evenodd"/></svg>
            </button>
            <h1 class="text-lg font-semibold text-gray-800">@yield('page-title', 'Dashboard')</h1>
        </div>
        <p class="text-sm text-gray-500 mt-0.5">@yield('breadcrumb', '')</p>
    </div>

    <div class="flex items-center gap-4">
        <button class="text-indigo-400">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118.6 14.6L18 14m-6 6v-2m0-4v-6m0 0L9 7m6 0l3 0"/></svg>
        </button>

        <div class="h-6 border-l border-gray-200"></div>

        <div class="flex items-center gap-3">
            <div class="text-sm font-medium text-gray-700">{{ auth()->user()->name ?? 'Guest' }}</div>
            @php $role = auth()->user()->role ?? 'GUEST'; @endphp
            @if($role === 'ADMIN')
                <div class="bg-indigo-100 text-indigo-700 text-xs px-2 py-0.5 rounded-full font-medium">Admin</div>
            @elseif($role === 'MAHASISWA')
                <div class="bg-blue-100 text-blue-700 text-xs px-2 py-0.5 rounded-full font-medium">Mahasiswa</div>
            @else
                <div class="bg-gray-100 text-gray-600 text-xs px-2 py-0.5 rounded-full font-medium">Guest</div>
            @endif
        </div>
    </div>
</header>
