<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $mahasiswaData = Mahasiswa::where('npm', Auth::user()?->npm ?? '')->with('krs.matakuliah')->first();

        $krsList = $mahasiswaData?->krs ?? collect();
        $krsCount = $krsList->count();
        $totalSKS = $krsList->sum(fn($k) => $k->matakuliah->sks ?? 0);

        return view('mahasiswa.dashboard', compact('krsList', 'krsCount', 'totalSKS'));
    }
}
