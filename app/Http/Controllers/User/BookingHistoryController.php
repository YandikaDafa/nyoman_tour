<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class BookingHistoryController extends Controller
{
    /**
     * Menampilkan daftar semua pesanan milik user yang sedang login.
     */
    public function index()
    {
        $bookings = Booking::where('id_user', Auth::id())
                    ->with(['package', 'payments']) 
                    ->latest()
                    ->get();

        return view('user.bookings', compact('bookings'));
    }

    /**
     * Menampilkan detail lengkap satu pesanan.
     */
    public function show($id)
    {
        $booking = Booking::where('id_bookings', $id)
                    ->where('id_user', Auth::id())
                    ->with(['package', 'guide', 'payments', 'pesertaTurs']) 
                    ->firstOrFail();

        return view('user.bookings_detail', compact('booking'));
    }

    /**
     * Membatalkan pesanan (Hanya jika status masih 'pending').
     */
    public function cancel($id)
    {
        $booking = Booking::where('id_bookings', $id)
                    ->where('id_user', Auth::id())
                    ->firstOrFail();

        if ($booking->status === 'pending') {
            $booking->update(['status' => 'cancelled']);
            return redirect()->route('user.bookings')->with('success', 'Booking successfully cancelled.');
        }

        return back()->with('error', 'Booking cannot be cancelled.');
    }

    /**
     * Proses unggah bukti pembayaran.
     */
    public function uploadProof(Request $request, $id)
    {
        // 1. Validasi input
        $request->validate([
            'bukti_bayar' => 'required|image|mimes:jpg,png,jpeg|max:2048',
        ], [
            'bukti_bayar.required' => 'Mohon unggah file bukti pembayaran.',
            'bukti_bayar.image'    => 'File harus berupa gambar.',
            'bukti_bayar.max'      => 'Ukuran gambar maksimal adalah 2MB.'
        ]);

        $booking = Booking::where('id_bookings', $id)
                    ->where('id_user', Auth::id())
                    ->firstOrFail();

        // Proteksi: Jangan biarkan upload jika sudah dibatalkan
        if ($booking->status === 'cancelled') {
            return back()->with('error', 'Unable to upload proof for a cancelled order.');
        }

        if ($request->hasFile('bukti_bayar')) {
            
            // 2. Hapus file lama jika ada (agar storage tidak penuh)
            $existingPayment = Payment::where('id_bookings', $id)->first();
            if ($existingPayment && $existingPayment->bukti_bayar) {
                $oldPath = public_path('assets/bukti_bayar/' . $existingPayment->bukti_bayar);
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }

            // 3. Simpan file baru
            $file = $request->file('bukti_bayar');
            $fileName = 'PAY_' . time() . '_' . $id . '.' . $file->getClientOriginalExtension();
            
            $path = public_path('assets/bukti_bayar');
            if (!File::isDirectory($path)) {
                File::makeDirectory($path, 0777, true, true);
            }
            
            $file->move($path, $fileName);

            // 4. Update database
            Payment::updateOrCreate(
                ['id_bookings' => $id], // Key pencari
                [
                    'jumlah'        => $booking->total_price,
                    'bukti_bayar'   => $fileName,
                    'status'        => 'pending',
                    'tanggal_bayar' => now(),
                ]
            );

            return back()->with('success', 'Proof of payment successfully uploaded! Waiting for admin verification.');
        }

        return back()->with('error', 'Failed to process file.');
    }
}