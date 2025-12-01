<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse; // <-- PASTIKAN INI ADA

class PageController extends Controller
{
    // Akses: Administrator, Supervisor, Operator
    public function dashboard(): JsonResponse
    {
        return response()->json([
            'page' => 'Dashboard Utama',
            'role' => Auth::user()->role,
        ]);
    }

    // Akses: Administrator, Operator
    public function absensi(): JsonResponse
    {
        return response()->json([
            'page' => 'Page Absensi',
            'role' => Auth::user()->role,
        ]);
    }
    
    // Akses: Administrator, Supervisor
    public function manajemenUser(): JsonResponse // <-- PASTIKAN NAMA FUNGSINYA BENAR
    {
        return response()->json([
            'page' => 'Manajemen User',
            'role' => Auth::user()->role,
        ]);
    }

    // Akses: Hanya Administrator
    public function reportKeuntungan(): JsonResponse // <-- PASTIKAN NAMA FUNGSINYA BENAR
    {
        return response()->json([
            'page' => 'Laporan Keuntungan & Finansial',
            'role' => Auth::user()->role,
        ]);
    }
}