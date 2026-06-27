@extends('layouts.app')
@section('page-title', 'Tambah Jadwal')
@section('breadcrumb', 'Jadwal / Tambah Baru')

@section('content')
<div class="max-w-2xl bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <div class="border-b pb-4 mb-4">
        <h3 class="font-semibold text-lg">Tambah Jadwal</h3>
    </div>

    <a href="#" onclick="history.back(); return false;" class="text-sm text-gray-500 hover:underline mb-4 inline-block">← Kembali</a>

    <form action="{{ route('admin.jadwal.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 gap-4">
            <div>
                <label class="text-sm font-medium text-gray-700 mb-1 block">Mata Kuliah</label>
                <select name="matakuliah_id" class="border border-gray-300 rounded-lg px-3 py-2 text-sm w-full">
                    <option value="">-- Pilih Mata Kuliah --</option>
                    @foreach($matakuliah as $mk)
                        <option value="{{ $mk->id }}">{{ $mk->kode_matakuliah }} - {{ $mk->nama_matakuliah }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="text-sm font-medium text-gray-700 mb-1 block">Dosen Pengajar</label>
                <select name="dosen_id" class="border border-gray-300 rounded-lg px-3 py-2 text-sm w-full">
                    <option value="">-- Pilih Dosen --</option>
                    @foreach($dosens as $dosen)
                        <option value="{{ $dosen->id }}">{{ $dosen->nidn }} - {{ $dosen->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="text-sm font-medium text-gray-700 mb-1 block">Kelas</label>
                <select name="kelas" class="border border-gray-300 rounded-lg px-3 py-2 text-sm w-full">
                    <option value="A">Kelas A</option>
                    <option value="B">Kelas B</option>
                    <option value="C">Kelas C</option>
                    <option value="D">Kelas D</option>
                </select>
            </div>

            <div>
                <label class="text-sm font-medium text-gray-700 mb-1 block">Hari</label>
                <select name="hari" class="border border-gray-300 rounded-lg px-3 py-2 text-sm w-full">
                    <option>Senin</option>
                    <option>Selasa</option>
                    <option>Rabu</option>
                    <option>Kamis</option>
                    <option>Jumat</option>
                    <option>Sabtu</option>
                </select>
            </div>

            <div>
                <label class="text-sm font-medium text-gray-700 mb-1 block">Jam Mulai</label>
                <input type="time" name="jam_mulai" class="border border-gray-300 rounded-lg px-3 py-2 text-sm w-full">
            </div>
        </div>

        <div class="flex gap-3 justify-end mt-6 pt-4 border-t">
            <a href="{{ route('admin.jadwal.index') }}" class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2 rounded-lg">Batal</a>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">Simpan Data</button>
        </div>
    </form>
</div>
@endsection
