@extends('layouts.app')
@section('page-title', 'Kartu Rencana Studi')
@section('breadcrumb', 'KRS / Aktif')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-4 border-b flex items-center justify-between">
            <div>
                <h3 class="font-semibold text-gray-900">KRS Aktif</h3>
                <p class="text-sm text-gray-500">Daftar mata kuliah yang diambil</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="" class="text-indigo-600 text-sm">Kelola KRS →</a>
                <a href="{{ route('mahasiswa.krs.export') }}" target="_blank" class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-2 rounded-lg text-sm">Export PDF</a>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-indigo-50 text-indigo-700 font-semibold text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3">No</th>
                        <th class="px-4 py-3">Kode MK</th>
                        <th class="px-4 py-3">Nama Mata Kuliah</th>
                        <th class="px-4 py-3">SKS</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($krsList as $item)
                        <tr class="border-b last:border-b-0">
                            <td class="px-4 py-3">{{ $loop->iteration }}</td>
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
                        <tr><td colspan="5">
                            <div class="text-center py-12">
                                <svg class="w-16 h-16 text-gray-200 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V7M3 7l9-4 9 4"/></svg>
                                <p class="text-gray-400 mt-2">Belum ada KRS</p>
                            </div>
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="bg-indigo-50 rounded-b-xl px-4 py-3 text-sm text-gray-700 flex items-center justify-end">
            <div class="font-semibold">Total: {{ $krsList->count() }} Mata Kuliah | {{ $totalSKS ?? 0 }} SKS</div>
        </div>
    </div>

    <div class="sticky top-6 bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <h3 class="font-semibold text-gray-900">+ Tambah KRS</h3>
        <form action="{{ route('mahasiswa.krs.store') }}" method="POST" class="mt-3">
            @csrf
            <div>
                <label class="text-sm font-medium text-gray-700 mb-1 block">Pilih Mata Kuliah</label>
                <select name="kode_matakuliah" class="border border-gray-300 rounded-lg px-3 py-2 text-sm w-full">
                    @foreach($availableMatakuliah as $mk)
                        <option value="{{ $mk->kode_matakuliah }}">{{ $mk->kode_matakuliah }} — {{ $mk->nama_matakuliah }} ({{ $mk->sks }} SKS)</option>
                    @endforeach
                </select>
            </div>

            <div class="mt-3 bg-blue-50 border border-blue-100 rounded-lg p-3 text-xs text-blue-700">
                Pastikan mata kuliah yang dipilih sesuai dengan jadwal yang tersedia
            </div>

            @if(($totalSKS ?? 0) >= 20)
                <div class="mt-3 bg-yellow-50 border border-yellow-200 text-yellow-800 rounded-lg px-4 py-3 text-sm">Batas maksimal 24 SKS hampir tercapai</div>
            @endif

            <button type="submit" class="mt-4 w-full bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">Ambil Mata Kuliah</button>
        </form>
    </div>
</div>
@endsection
