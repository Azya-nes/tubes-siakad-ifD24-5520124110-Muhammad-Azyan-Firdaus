@extends('layouts.app')
@section('page-title', 'Data KRS Mahasiswa')
@section('breadcrumb', 'KRS / Data')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100">
        <p class="text-xs text-gray-500 uppercase tracking-wider">Total KRS Aktif</p>
        <p class="text-2xl font-bold">{{ $totalKRSAktif ?? 0 }}</p>
    </div>
    <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100">
        <p class="text-xs text-gray-500 uppercase tracking-wider">Total Mahasiswa Mendaftar</p>
        <p class="text-2xl font-bold">{{ $totalMahasiswaMendaftar ?? 0 }}</p>
    </div>
    <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100">
        <p class="text-xs text-gray-500 uppercase tracking-wider">Total SKS Keseluruhan</p>
        <p class="text-2xl font-bold">{{ $totalSKSKeseluruhan ?? 0 }}</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-4 border-b flex items-center justify-between">
        <div>
            <h3 class="font-semibold text-gray-900">Data KRS</h3>
            <p class="text-sm text-gray-500">Filter dan kelola entri KRS</p>
        </div>
        <form method="GET">
            <select name="mahasiswa_id" onchange="this.form.submit()" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
                <option value="">Semua Mahasiswa</option>
                @foreach($mahasiswas as $m)
                    <option value="{{ $m->npm }}" {{ request('mahasiswa_id') == $m->npm ? 'selected' : '' }}>{{ $m->nama }}</option>
                @endforeach
            </select>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-indigo-50 text-indigo-700 font-semibold text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-4 py-3">No</th>
                    <th class="px-4 py-3">Nama Mahasiswa</th>
                    <th class="px-4 py-3">NPM</th>
                    <th class="px-4 py-3">Mata Kuliah</th>
                    <th class="px-4 py-3">Kode MK</th>
                    <th class="px-4 py-3">SKS</th>
                    <th class="px-4 py-3">Tanggal Ambil</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($krs as $item)
                    <tr class="border-b last:border-b-0">
                        <td class="px-4 py-3">{{ $loop->iteration + (($krs->currentPage()-1) * $krs->perPage()) }}</td>
                        <td class="px-4 py-3">{{ $item->mahasiswa->nama ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $item->mahasiswa->npm ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $item->matakuliah->nama_matakuliah ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $item->matakuliah->kode_matakuliah ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $item->matakuliah->sks ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $item->created_at->format('d M Y') }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.krs.edit', $item) }}" class="text-indigo-600 hover:underline mr-3">Edit</a>
                            <form action="{{ route('admin.krs.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">
                        <div class="text-center py-12">
                            <svg class="w-16 h-16 text-gray-200 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V7M3 7l9-4 9 4"/></svg>
                            <p class="text-gray-400 mt-2">Belum ada data KRS</p>
                        </div>
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4">
        {{ $krs->links() }}
    </div>
</div>
@endsection
