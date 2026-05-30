<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service; 
use Illuminate\Http\Request;

class ServiceController extends Controller {
    
    public function index() {
        $services = Service::all();
        return view('admin.services.index', compact('services'));
    }
    
    public function store(Request $request)
    {
        // 1. Validasi data
        $request->validate([
            'service_name' => 'required|string|max:255',
            'price' => 'required|numeric',
        ]);

        // 2. Simpan ke database
        Service::create([
            'service_name' => $request->service_name,
            'price' => $request->price,
        ]);

        return redirect()->back()->with('success', 'Layanan berhasil ditambahkan!');
    }

    /**
     * Menghapus layanan tambahan
     */
    public function destroy($id)
    {
        // Karena di Model didefinisikan $primaryKey = 'id_services', 
        // findOrFail akan otomatis mencari kolom id_services tersebut.
        $service = Service::findOrFail($id);
        $service->delete();

        return redirect()->back()->with('success', 'Layanan berhasil dihapus!');
    }
}