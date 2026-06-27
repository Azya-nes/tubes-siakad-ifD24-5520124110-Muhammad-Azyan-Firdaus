@extends('layouts.app')
@section('page-title', 'Jadwal Perkuliahan')
@section('breadcrumb', 'Jadwal / Perkuliahan')

@section('content')
@php $grouped = $jadwals->groupBy('hari'); @endphp

@foreach($grouped as $day => $items)
    <div class="mb-6">
        <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3 flex items-center gap-2">
            <span class="w-2 h-2 bg-indigo-500 rounded-full"></span>
            {{ $day }}
        </h3>
        <div class="space-y-2">
            @foreach($items as $jadwal)
                <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 flex items-center justify-between">
                    <div>
                        <div class="inline-block bg-indigo-100 text-indigo-700 font-mono text-sm px-3 py-1 rounded-lg">{{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }}</div>
                        <div class="font-semibold text-gray-900 mt-2">{{ $jadwal->matakuliah->nama_matakuliah ?? '-' }}</div>
                        <div class="text-sm text-gray-500">Dosen: {{ $jadwal->dosen->nama ?? '-' }}</div>
                    </div>
                    <div>
                        <div class="text-sm bg-gray-50 border border-gray-100 px-3 py-1 rounded-full">Kelas {{ $jadwal->kelas }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endforeach

@endsection
