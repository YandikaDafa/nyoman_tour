<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Service;
use App\Models\Payment;
use App\Models\PesertaTur;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $bookings = Booking::with(['package', 'payments', 'pesertaTurs', 'guide'])
                    ->latest()
                    ->get();

        foreach ($bookings as $b) {
            // Cari Guide yang sibuk pada tanggal tur yang sama
            $busyGuideIds = Booking::where('tour_date', $b->tour_date)
                            ->whereIn('status', ['confirmed', 'completed'])
                            ->whereNotNull('id_guide')
                            ->pluck('id_guide');

            // Guide yang tersedia untuk opsi ganti manual di Admin
            $b->availableGuides = User::where('role', 'guide')
                            ->whereNotIn('id', $busyGuideIds)
                            ->withCount('bookings')
                            ->get();
        }

        return view('admin.bookings.index', compact('bookings'));
    }

    public function store(Request $request) 
{
    if (!auth()->check()) {
        return redirect()->route('login')->with('error', 'Please login first to order.');
    }

    // Validasi input dari form (image_8add74.png)
    $request->validate([
        'id_packages'    => 'required|exists:packages,id_packages',
        'name'           => 'required|string|max:255',
        'phone'          => 'required|string|max:20',
        'tour_date'      => 'required|date|after_or_equal:today',
        'peserta'        => 'required|numeric|min:1',
        'total_price'    => 'required|numeric', 
        'nama_peserta'   => 'required|array|min:1',
        'usia_peserta'   => 'required|array',
        'jenis_kelamin'  => 'required|array',
        'services'       => 'nullable|array', 
    ]);

    DB::beginTransaction();
    try {
        
        // --- 2. SIMPAN DATA BOOKING ---
        // Sesuai struktur image_8a61b1.jpg
        $booking = Booking::create([
            'id_user'     => auth()->id(), 
            'id_package'  => $request->id_packages, 
            'id_guide'    => null, 
            'name'        => $request->name,
            'email'       => auth()->user()->email, 
            'phone'       => $request->phone,
            'tour_date'   => $request->tour_date,
            'peserta'     => $request->peserta,
            'total_price' => $request->total_price, 
            'status'      => 'pending', 
        ]);

        // --- 3. SIMPAN PESERTA TUR ---
        // Sesuai struktur image_8a6d4c.jpg (Kolom: id_bookings)
        foreach ($request->nama_peserta as $key => $nama) {
            PesertaTur::create([
                'id_bookings'   => $booking->id_bookings, 
                'nama_peserta'  => $nama,
                'usia'          => $request->usia_peserta[$key],
                'jenis_kelamin' => $request->jenis_kelamin[$key],
            ]);
        }

        // --- 4. SIMPAN LAYANAN TAMBAHAN (Jika Ada) ---
        if ($request->has('services')) {
            $booking->services()->attach($request->services);
        }

        DB::commit(); 
        return redirect()->route('user.bookings')->with('success', 'An admin will contact you to process the payment.');

    } catch (\Exception $e) {
        DB::rollback(); // Batalkan semua jika ada satu saja yang gagal
        return back()->withInput()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
    }
}

    public function updateStatus(Request $request, $id)
    {
        // 1. Validasi: Jika status 'confirmed', maka id_guide wajib diisi
        $request->validate([
            'status' => 'required',
            'id_guide' => $request->status == 'confirmed' ? 'required' : 'nullable',
        ], [
            // Pesan error custom dalam Bahasa Inggris (sesuai tema internasional Anda)
            'id_guide.required' => 'Please assign a guide before confirming the booking.',
        ]);

        $booking = Booking::where('id_bookings', $id)->firstOrFail();
        
        // 2. Update data
        $booking->update([
            'status'   => $request->status,
            'id_guide' => $request->id_guide ?? $booking->id_guide
        ]);

        // 3. Logika Pembayaran (Tetap sama seperti kode Anda)
        $payment = Payment::where('id_bookings', $id)->first();
        if ($payment) {
            if (in_array($request->status, ['confirmed', 'completed'])) {
                $payment->update(['status' => 'success']);
            } elseif ($request->status == 'cancelled') {
                $payment->update(['status' => 'failed']);
            }
        }
        return back()->with('success', 'Booking status updated successfully!');
    }

    public function autoAssign($id)
    {
        $booking = Booking::findOrFail($id);

        // 1. Cari Guide yang sibuk pada tanggal tur tersebut
        $busyGuideIds = Booking::where('tour_date', $booking->tour_date)
                                ->whereIn('status', ['confirmed', 'completed'])
                                ->whereNotNull('id_guide')
                                ->pluck('id_guide');

        // 2. Cari Guide yang tersedia dan memiliki beban kerja paling sedikit (biar adil)
        $bestGuide = User::where('role', 'guide')
                        ->whereNotIn('id', $busyGuideIds)
                        ->withCount('bookings')
                        ->orderBy('bookings_count', 'asc')
                        ->first();

        if (!$bestGuide) {
            return back()->with('error', 'Kuota Guide penuh untuk tanggal tersebut dan pesanan tidak dapat diproses');
        }

        // 3. Update status booking dan assign guide tersebut
        $booking->update([
            'id_guide' => $bestGuide->id,
            'status' => 'confirmed'
        ]);

        // 4. Update status pembayaran jika ada
        $payment = Payment::where('id_bookings', $id)->first();
        if ($payment) {
            $payment->update(['status' => 'success']);
        }

        return back()->with('success', 'Successfully assigned ' . $bestGuide->name . ' and confirmed the booking!');
    }

    public function destroy($id)
    {
        $booking = Booking::where('id_bookings', $id)->firstOrFail();
        $booking->payments()->delete();
        $booking->pesertaTurs()->delete();
        $booking->services()->detach();
        $booking->delete();

        return back()->with('success', 'Booking successfully deleted.');
    }

    public function uploadProof(Request $request, $id)
    {
        // 1. Validasi input dengan nama 'bukti_bayar'
        $request->validate([
            'bukti_bayar' => 'required|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        // 2. Cari data booking
        $booking = Booking::where('id_bookings', $id)->firstOrFail();

        if ($request->hasFile('bukti_bayar')) {
            $file = $request->file('bukti_bayar');
            
            // Buat nama file unik
            $fileName = time() . '_bukti_' . $id . '.' . $file->getClientOriginalExtension();
            
            // 3. Pindahkan ke folder public/assets/bukti_bayar
            $file->move(public_path('assets/bukti_bayar'), $fileName);

            // 4. Simpan ke database (Tabel Payments)
            // Sesuaikan nama kolom database Anda di sini
            Payment::updateOrCreate(
                ['id_bookings' => $id], 
                [
                    'bukti_bayar'   => $fileName, // Menyimpan nama file ke kolom bukti_bayar
                    'jumlah'        => $booking->total_price,
                    'status'        => 'pending',
                    'tanggal_bayar' => now(),
                ]
            );

            return back()->with('success', 'Proof of payment uploaded successfully!');
        }

        return back()->with('error', 'File tidak ditemukan.');
    }
}