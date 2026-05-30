<?php

namespace App\Http\Controllers\Guide;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuideDashboardController extends Controller
{
    public function index()
{
    $currentGuideId = Auth::id();
    
    // Ambil bulan dan tahun sekarang
    $thisMonth = now()->month;
    $thisYear = now()->year;

    // 1. Ambil Booking yang SEDANG AKTIF (Confirmed)
    // Sesuai revisi: Hanya yang sudah dikonfirmasi (confirmed)
    $myBookings = Booking::with(['package', 'pesertaTurs'])
        ->where('id_guide', $currentGuideId)
        ->where('status', 'confirmed') 
        ->orderBy('tour_date', 'asc')
        ->get();

    // 2. Ambil Statistik untuk Dashboard Guide
    $stats = [
        // Total seluruh tour yang pernah diselesaikan (History)
        'total_tours' => Booking::where('id_guide', $currentGuideId)
                        ->where('status', 'completed')
                        ->count(),
                        
        // REVISI DOSEN: Menghitung tour selesai HANYA bulan ini
        'completed_this_month' => Booking::where('id_guide', $currentGuideId)
                                ->where('status', 'completed')
                                ->whereMonth('tour_date', $thisMonth)
                                ->whereYear('tour_date', $thisYear)
                                ->count(),

        'upcoming_tours' => $myBookings->count(),
    ];

    return view('guide.dashboard', compact('myBookings', 'stats'));
}

    /**
     * Menampilkan detail pesanan termasuk daftar peserta dan itinerary
     */
    public function show($id)
    {
        // Pastikan mencari berdasarkan id_bookings sesuai struktur tabel Anda
        $booking = Booking::with(['package.itineraries', 'pesertaTurs', 'services'])
            ->where('id_bookings', $id)
            ->where('id_guide', Auth::id()) // Keamanan: Guide hanya bisa melihat tugasnya sendiri
            ->firstOrFail();

        return view('guide.booking_detail', compact('booking'));
    }

    /**
     * Logika untuk Guide menyelesaikan tugas tour
     */
    public function completeTour($id)
    {
        $booking = Booking::where('id_bookings', $id)
            ->where('id_guide', Auth::id())
            ->firstOrFail();

        // Update status booking menjadi completed
        $booking->update(['status' => 'completed']);

        // Pastikan status pembayaran tetap success (aman)
        $payment = Payment::where('id_bookings', $id)->first();
        if ($payment) {
            $payment->update(['status' => 'success']);
        }

        return redirect()->route('guide.dashboard')->with('success', 'Selamat! Tour telah diselesaikan.');
    }

    /**
     * Menampilkan profil Guide
     */
    public function profile()
    {
        $guide = Auth::user(); 
        return view('guide.profile', compact('guide'));
    }
}