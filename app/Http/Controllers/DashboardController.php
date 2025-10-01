<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\MataKuliah;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik umum
        $totalDosen = Dosen::count();
        $totalMataKuliah = MataKuliah::count();
        $avgSks = MataKuliah::avg('sks');
        
        // Data untuk Chart: Jumlah Mata Kuliah per Dosen
        $dosenWithMK = Dosen::withCount('mataKuliahs')
            ->orderBy('mata_kuliahs_count', 'desc')
            ->take(10)
            ->get();
        
        // Prepare data untuk Chart.js
        $chartLabels = $dosenWithMK->pluck('nama')->toArray();
        $chartData = $dosenWithMK->pluck('mata_kuliahs_count')->toArray();
        
        // Dosen dengan mata kuliah terbanyak
        $topDosen = Dosen::withCount('mataKuliahs')
            ->orderBy('mata_kuliahs_count', 'desc')
            ->take(5)
            ->get();
        
        // Mata kuliah terbaru
        $recentMataKuliah = MataKuliah::with('dosen')
            ->latest()
            ->take(5)
            ->get();
        
        return view('dashboard.index', compact(
            'totalDosen',
            'totalMataKuliah',
            'avgSks',
            'chartLabels',
            'chartData',
            'topDosen',
            'recentMataKuliah'
        ));
    }
}