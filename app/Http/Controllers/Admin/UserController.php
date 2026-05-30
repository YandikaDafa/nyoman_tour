<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
{
    $thisMonth = now()->month;
    $thisYear = now()->year;

    // 1. Ambil semua guide untuk tabel utama
    $guides = User::where('role', 'guide')->latest()->get();

    // 2. Ambil Top 3 Guide Teraktif bulan ini (Revisi Dosen)
    $topGuides = User::where('role', 'guide')
        ->withCount(['bookings' => function($query) use ($thisMonth, $thisYear) {
            $query->where('status', 'completed')
                  ->whereMonth('tour_date', $thisMonth)
                  ->whereYear('tour_date', $thisYear);
        }])
        ->orderBy('bookings_count', 'desc')
        ->take(3)
        ->get();

    // Kita tetap arahkan ke insertguide sesuai file yang Anda miliki
    return view('admin.insertguide', compact('guides', 'topGuides'));
}

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'guide', // Otomatis menjadi guide
        ]);

        return redirect()->back()->with('success', 'Guide baru berhasil didaftarkan!');
    }

    public function destroy($id)
    {
        // 1. Cari user yang akan dihapus
        $user = User::findOrFail($id);

        // 2. Jika user adalah guide, set id_guide di tabel bookings menjadi null
        if ($user->role === 'guide') {
            \App\Models\Booking::where('id_guide', $id)->update(['id_guide' => null]);
        }

        // 3. Sekarang user aman untuk dihapus
        $user->delete();

        return back()->with('success', 'Akun Guide berhasil dihapus tanpa menghapus data riwayat tour.');
    }

    public function update(Request $request, $id)
    {
        // 1. Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'password' => 'nullable|string|min:8', // nullable karena password tidak wajib diubah
        ]);

        $user = User::findOrFail($id);

        // 2. Siapkan data untuk diupdate
        $user->name = $request->name;
        $user->email = $request->email;

        // 3. Hanya update password jika admin mengisi kolom password
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->back()->with('success', 'Data Guide ' . $user->name . ' berhasil diperbarui!');
    }
}