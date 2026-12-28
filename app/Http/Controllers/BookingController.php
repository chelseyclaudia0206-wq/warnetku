<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Computer;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    private function cekPelanggan(): void
    {
        abort_unless(Auth::user()->isPelanggan(), 403);
    }

    public function create()
    {
        $this->cekPelanggan();

        return view('booking.create', ['computers' => Computer::all()]);
    }

    public function store(Request $request)
    {
        $this->cekPelanggan();

        $data = $request->validate([
            'computer_id' => 'required|exists:computers,id',
            'waktu_mulai' => 'required|date|after:' . now('Asia/Jakarta')->format('Y-m-d H:i'),
            'durasi'      => 'required|integer|min:1|max:12',
        ]);

        // Cek apakah komputer sudah dipesan di jam tersebut
        $mulai = Carbon::parse($data['waktu_mulai']);
        $selesai = $mulai->copy()->addHours((int) $data['durasi']);

        $bentrok = Booking::where('computer_id', $data['computer_id'])
            ->where('waktu_mulai', '<', $selesai)
            ->get()
            ->contains(fn ($b) => Carbon::parse($b->waktu_mulai)->addHours((int) $b->durasi)->gt($mulai));

        if ($bentrok) {
            return back()->withInput()
                ->withErrors(['computer_id' => 'Komputer sudah dipesan di jam itu.']);
        }

        // Hitung harga dan diskon
        $komputer = Computer::findOrFail($data['computer_id']);
        $total = $komputer->harga_per_jam * $data['durasi'];

        $persen = 0;
        if ($data['durasi'] >= 5) {
            $persen = 20;
        } elseif ($data['durasi'] >= 3) {
            $persen = 10;
        }

        $diskon = intdiv($total * $persen, 100);

        Booking::create([
            'user_id'       => Auth::id(),
            'computer_id'   => $komputer->id,
            'waktu_mulai'   => $mulai,
            'durasi'        => $data['durasi'],
            'harga_per_jam' => $komputer->harga_per_jam,
            'total_harga'   => $total,
            'diskon'        => $diskon,
            'total_bayar'   => $total - $diskon,
        ]);

        return redirect()->route('booking.index')->with('success', 'Booking berhasil!');
    }

    public function index()
    {
        $this->cekPelanggan();

        $bookings = Booking::with('computer')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('booking.index', compact('bookings'));
    }
}