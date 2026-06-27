@extends('layouts.app')
@section('page-title', 'Data Dosen')
@section('breadcrumb', 'Data Dosen')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-xl font-semibold">Data Dosen</h2>
        <p class="text-sm text-gray-500">Kelola data tenaga pengajar</p>
    </div>
    <div>
        <a href="{{ route('admin.dosen.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium">+ Tambah Dosen</a>
    </div>
</div>

<form method="GET" class="mb-4">
    <div class="relative">
        <svg class="w-4 h-4 absolute left-3 top-2.5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
        <input type="text" name="search" placeholder="Cari NIDN atau nama dosen..." value="{{ request('search') }}" class="pl-9 pr-4 py-2 border border-gray-300 rounded-lg text-sm w-72 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
    </div>
</form>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-indigo-50 text-indigo-700 font-semibold text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-4 py-3">No</th>
                    <th class="px-4 py-3">NIDN</th>
                    <th class="px-4 py-3">Nama Dosen</th>
                    <th class="px-4 py-3">Jumlah Jadwal</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dosens as $dosen)
                    <tr class="border-b last:border-b-0">
                        <td class="px-4 py-3">{{ $loop->iteration + (($dosens->currentPage()-1) * $dosens->perPage()) }}</td>
                        <td class="px-4 py-3">{{ $dosen->nidn }}</td>
                        <td class="px-4 py-3">{{ $dosen->nama }}</td>
                        <td class="px-4 py-3"><span class="bg-indigo-100 text-indigo-700 rounded-full px-2 text-xs">{{ $dosen->jadwal_count ?? 0 }} jadwal</span></td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.dosen.edit', $dosen) }}" class="text-indigo-600 hover:underline mr-3">Edit</a>
                            <form action="{{ route('admin.dosen.destroy', $dosen) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">
                        <div class="text-center py-12">
                            <svg class="w-16 h-16 text-gray-200 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V7M3 7l9-4 9 4"/></svg>
                            <p class="text-gray-400 mt-2">Belum ada data dosen</p>
                            <a href="{{ route('admin.dosen.create') }}" class="inline-block mt-3 bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm">Tambah Dosen Pertama</a>
                        </div>
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4">
        {{ $dosens->links() }}
    </div>
</div>
@endsection
