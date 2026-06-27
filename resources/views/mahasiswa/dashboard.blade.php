@extends('layouts.app')
@section('page-title', 'Dashboard Mahasiswa')
@section('breadcrumb', 'Beranda / Dashboard')

@section('content')
<div class="bg-gradient-to-r from-indigo-600 to-indigo-800 rounded-xl p-6 mb-6 text-white">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold">Selamat datang, {{ auth()->user()->name }}</h2>
            <p class="text-indigo-200 mt-1">Semester Ganjil 2024/2025</p>
        </div>
        <div class="opacity-20">
            <svg class="w-24 h-24" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 14l9-5-9-5-9 5 9 5z"/></svg>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
    <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100">
        <p class="text-xs text-gray-500 uppercase tracking-wider">Mata Kuliah Diambil</p>
        <p class="text-2xl font-bold">{{ $krsCount ?? 0 }}</p>
    </div>
    <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100">
        <p class="text-xs text-gray-500 uppercase tracking-wider">Total SKS</p>
        <p class="text-2xl font-bold">{{ $totalSKS ?? 0 }}</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100">
    <div class="p-4 border-b flex items-center justify-between">
        <div>
            <h3 class="font-semibold text-gray-900">KRS Saya</h3>
            <p class="text-sm text-gray-500">Kelola KRS →</p>
        </div>
        <a href="{{ route('mahasiswa.krs.index') }}" class="text-indigo-600 text-sm">Kelola KRS →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-indigo-50 text-indigo-700 font-semibold text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-4 py-3">Kode MK</th>
                    <th class="px-4 py-3">Nama Mata Kuliah</th>
                    <th class="px-4 py-3">SKS</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($krsList as $item)
                    <tr class="border-b last:border-b-0">
                        <td class="px-4 py-3">{{ $item->matakuliah->kode_matakuliah }}</td>
                        <td class="px-4 py-3">{{ $item->matakuliah->nama_matakuliah }}</td>
                        <td class="px-4 py-3"><span class="bg-blue-100 text-blue-700 rounded-full px-2 text-xs">{{ $item->matakuliah->sks }} SKS</span></td>
                        <td class="px-4 py-3">
                            <form action="{{ route('mahasiswa.krs.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus KRS ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4">
                        <div class="text-center py-12">
                            <svg class="w-16 h-16 text-gray-200 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V7M3 7l9-4 9 4"/></svg>
                            <p class="text-gray-400 mt-2">Belum ada KRS aktif</p>
                        </div>
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="bg-indigo-50 rounded-b-xl px-4 py-3 text-sm text-gray-700 flex items-center justify-end">
        <div class="font-semibold">Total SKS: {{ $totalSKS ?? 0 }}</div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
    <a href="{{ route('mahasiswa.jadwal.index') }}" class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 flex items-center gap-4">
        <div class="w-12 h-12 bg-indigo-50 rounded-lg flex items-center justify-center">
            <svg class="w-6 h-6 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M3 11h18M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </div>
        <div>
            <div class="font-semibold">Lihat Jadwal</div>
            <div class="text-sm text-gray-500">Jadwal perkuliahan Anda</div>
        </div>
    </a>

    <a href="{{ route('mahasiswa.krs.index') }}" class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 flex items-center gap-4">
        <div class="w-12 h-12 bg-indigo-50 rounded-lg flex items-center justify-center">
            <svg class="w-6 h-6 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        </div>
        <div>
            <div class="font-semibold">Ambil KRS</div>
            <div class="text-sm text-gray-500">Tambah atau hapus mata kuliah</div>
        </div>
    </a>
</div>
@endsection
