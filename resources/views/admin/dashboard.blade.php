@extends('layouts.app')
@section('page-title', 'Dashboard Admin')
@section('breadcrumb', 'Beranda / Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">
    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 font-medium uppercase tracking-wider">Total Dosen</p>
                <p class="text-3xl font-bold text-gray-900 mt-1">{{ $totalDosen ?? 0 }}</p>
                <p class="text-xs text-gray-400 mt-1">Tenaga Pengajar Aktif</p>
            </div>
            <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/></svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 font-medium uppercase tracking-wider">Mahasiswa</p>
                <p class="text-3xl font-bold text-gray-900 mt-1">{{ $totalMahasiswa ?? 0 }}</p>
                <p class="text-xs text-gray-400 mt-1">Total Mahasiswa Terdaftar</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m0 0a4 4 0 100-8 4 4 0 000 8z"/></svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 font-medium uppercase tracking-wider">Mata Kuliah</p>
                <p class="text-3xl font-bold text-gray-900 mt-1">{{ $totalMatakuliah ?? 0 }}</p>
                <p class="text-xs text-gray-400 mt-1">Daftar Mata Kuliah</p>
            </div>
            <div class="w-12 h-12 bg-violet-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-violet-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6l8 4-8 4-8-4 8-4z"/></svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 font-medium uppercase tracking-wider">Total KRS</p>
                <p class="text-3xl font-bold text-gray-900 mt-1">{{ $totalKRS ?? 0 }}</p>
                <p class="text-xs text-gray-400 mt-1">Transaksi KRS</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-purple-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m2 0a2 2 0 100-4H7a2 2 0 100 4m0 8h10a2 2 0 002-2V7"/></svg>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-5 py-4 flex items-center justify-between border-b">
            <div>
                <h3 class="font-semibold text-gray-900">KRS Terbaru</h3>
                <p class="text-xs text-gray-500">Transaksi KRS 5 terbaru</p>
            </div>
            <a href="{{ route('admin.krs.index') }}" class="text-indigo-600 text-sm font-medium">Lihat Semua →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-indigo-50 text-indigo-700 font-semibold text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3">Mahasiswa</th>
                        <th class="px-4 py-3">Mata Kuliah</th>
                        <th class="px-4 py-3">SKS</th>
                        <th class="px-4 py-3">Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($latestKRS as $krs)
                        <tr class="border-b last:border-b-0">
                            <td class="px-4 py-3">{{ $krs->mahasiswa->nama ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $krs->matakuliah->nama_matakuliah ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $krs->matakuliah->sks ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $krs->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4">
                            <div class="text-center py-12">
                                <svg class="w-16 h-16 text-gray-200 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V7M3 7l9-4 9 4"/></svg>
                                <p class="text-gray-400 mt-2">Belum ada data KRS</p>
                            </div>
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-900">Jadwal Hari Ini</h3>
            <span class="text-sm text-gray-500">{{ 
                \Carbon\Carbon::now()->translatedFormat('l, d M Y')
            }}</span>
        </div>
        <div class="space-y-3">
            @forelse($todayJadwals as $jadwal)
                <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 border-l-4 border-indigo-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="font-semibold text-gray-900">{{ $jadwal->matakuliah->nama_matakuliah ?? '-' }}</div>
                            <div class="text-sm text-gray-500">{{ $jadwal->dosen->nama ?? '-' }} • {{ $jadwal->kelas }}</div>
                        </div>
                        <div class="text-sm text-gray-500 font-mono">{{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} WIB</div>
                    </div>
                </div>
            @empty
                <div class="text-center py-12 text-gray-400">
                    <svg class="w-16 h-16 mx-auto mb-4 text-gray-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M3 11h18M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <p>Belum ada jadwal hari ini</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
