<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Prescription;

class DashboardController extends Controller
{
    public function index()
    {
        $totalResep = Prescription::count();
        $resepHariIni = Prescription::whereDate('tanggal_resep', today())->count();
        $totalPasien = Patient::count();
        $totalDokter = Doctor::count();

        $recent = Prescription::with(['doctor', 'patient'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'totalResep',
            'resepHariIni',
            'totalPasien',
            'totalDokter',
            'recent'
        ));
    }
}
