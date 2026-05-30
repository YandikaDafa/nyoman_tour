<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Package; // Menghubungkan ke Model Package

class LandingPageController extends Controller
{
    /**
     * Menampilkan semua paket tur di halaman utama (welcome.blade.php)
     */
    public function index()
    {
        // Mengambil semua data dari tabel packages
        $packages = Package::all(); 
        
        return view('welcome', compact('packages'));
    }

    public function show($id)
{
    // Eager loading itineraries agar jadwal muncul berurutan
    $package = Package::with(['itineraries' => function($query) {
        $query->orderBy('day_number', 'asc')->orderBy('time', 'asc');
    }])->where('id_packages', $id)->firstOrFail();
    
    // Ambil data layanan untuk sidebar booking
    $services = \App\Models\Service::all(); 

    // SESUAIKAN PATH KE: resources/views/admin/package/package-detail.blade.php
    return view('admin.packages.package-detail', compact('package', 'services'));
}
}