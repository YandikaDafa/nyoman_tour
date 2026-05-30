<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 
use App\Models\Package;
use App\Models\Itinerary;
use App\Models\Service;
use Illuminate\Support\Facades\Storage;

class PackageController extends Controller
{
    /**
     * Menampilkan Daftar Paket (Halaman Utama Admin Packages)
     */
    public function index() {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        // Ambil paket beserta jumlah itinerary-nya untuk informasi di tabel
        $packages = Package::withCount('itineraries')->latest()->get();
        
        // Ambil services untuk ditampilkan di tab/bagian layanan
        $services = Service::all();

        // Cari baris ini di PackageController
        return view('admin.packages.index', compact('packages', 'services'));
    }

    /**
     * Menampilkan form tambah paket baru
     */
    public function create()
    {
        return view('admin.packages.create');
    }

    /**
     * Menyimpan paket tur baru beserta Itinerary-nya
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'img' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'price' => 'required|numeric',
            'duration' => 'required|string',
            'destinations' => 'required|string',
        ]);

        // 1. Upload Gambar
        $imageName = time().'.'.$request->img->extension();  
        $request->img->move(public_path('assets/landing/img'), $imageName);

        // 2. Simpan Paket Utama
        $package = Package::create([
            'title'        => $request->title,
            'img'          => $imageName,
            'price'        => $request->price,
            'description'  => $request->description,
            'duration'     => $request->duration,
            'destinations' => $request->destinations,
        ]);

        // 3. Simpan Itineraries jika ada
        if ($request->has('itineraries')) {
            foreach ($request->itineraries as $itineraryData) {
                if (!empty($itineraryData['activity'])) { // Pastikan tidak menyimpan baris kosong
                    $package->itineraries()->create([
                        'id_packages' => $package->id_packages,
                        'day_number'  => $itineraryData['day_number'],
                        'time'        => $itineraryData['time'],
                        'activity'    => $itineraryData['activity'],
                        'description' => $itineraryData['description'] ?? null,
                    ]);
                }
            }
        }

        return redirect()->route('admin.packages.index')->with('success', 'Package dan Itineraries saved!');
    }

    /**
     * Menampilkan form edit paket
     */
    public function edit($id)
    {
        $package = Package::with('itineraries')->where('id_packages', $id)->firstOrFail();
        return view('admin.packages.edit', compact('package'));
    }

    /**
     * Memperbarui data paket dan itinerary
     */
    public function update(Request $request, $id)
    {
        $package = Package::where('id_packages', $id)->firstOrFail();

        $data = $request->only(['title', 'price', 'description', 'duration', 'destinations']);
        
        // Update Gambar jika ada yang baru
        if ($request->hasFile('img')) {
            if(file_exists(public_path('assets/landing/img/'.$package->img))){
                unlink(public_path('assets/landing/img/'.$package->img));
            }
            $imageName = time().'.'.$request->img->extension();  
            $request->img->move(public_path('assets/landing/img'), $imageName);
            $data['img'] = $imageName;
        }

        $package->update($data);

        // Update Itineraries: Hapus yang lama, masukkan yang baru (cara paling aman)
        $package->itineraries()->delete(); 
        
        if ($request->has('itineraries')) {
            foreach ($request->itineraries as $itineraryData) {
                if (!empty($itineraryData['activity'])) {
                    $package->itineraries()->create([
                        'id_packages' => $package->id_packages,
                        'day_number'  => $itineraryData['day_number'],
                        'time'        => $itineraryData['time'],
                        'activity'    => $itineraryData['activity'],
                        'description' => $itineraryData['description'] ?? null,
                    ]);
                }
            }
        }

        return redirect()->route('admin.packages.index')->with('success', 'Package berhasil diperbaharui!');
    }

    /**
     * Menghapus Paket Tur
     */
    public function destroy($id)
    {
        $package = Package::where('id_packages', $id)->firstOrFail();
        
        // Hapus file gambar dari folder
        if(file_exists(public_path('assets/landing/img/'.$package->img))){
            unlink(public_path('assets/landing/img/'.$package->img));
        }

        // Itineraries akan terhapus otomatis jika Anda menggunakan onDelete('cascade') di database
        // Jika tidak, hapus manual:
        $package->itineraries()->delete();
        $package->delete();

        return redirect()->back()->with('success', 'Package berhasil dihapus!');
    }

    // --- FITUR SERVICES (LAYANAN TAMBAHAN) ---

    public function storeService(Request $request)
    {
        $request->validate([
            'service_name' => 'required|string|max:255',
            'price'        => 'required|numeric',
        ]);

        Service::create($request->all());
        return redirect()->back()->with('success', 'Service berhasil ditambahkan!');
    }

    public function destroyService($id)
    {
        $service = Service::findOrFail($id);
        $service->delete();
        return redirect()->back()->with('success', 'Service berhasil didelete!');
    }
}