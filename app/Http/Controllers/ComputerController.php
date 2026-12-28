<?php

namespace App\Http\Controllers;

use App\Models\Computer;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Validation\Rule;

class ComputerController extends Controller implements HasMiddleware
{
    // Semua fungsi butuh login. Selain daftar pelanggan, hanya untuk Admin.
    public static function middleware(): array
    {
        return [
            'auth',
            new Middleware(function (Request $request, Closure $next) {
                abort_unless($request->user()->isAdmin(), 403, 'Khusus Admin.');

                return $next($request);
            }, except: ['daftar']),
        ];
    }

    public function index()
    {
        return view('computers.index', ['computers' => Computer::orderBy('nama')->get()]);
    }

    // Halaman daftar komputer untuk pelanggan.
    public function daftar()
    {
        return view('computers.daftar', ['computers' => Computer::orderBy('nama')->get()]);
    }

    public function create()
    {
        return view('computers.form', ['computer' => new Computer]);
    }

    public function store(Request $request)
    {
        Computer::create($this->validasi($request));

        return redirect()->route('computers.index')->with('success', 'Komputer ditambahkan.');
    }

    public function edit(Computer $computer)
    {
        return view('computers.form', compact('computer'));
    }

    public function update(Request $request, Computer $computer)
    {
        $computer->update($this->validasi($request, $computer));

        return redirect()->route('computers.index')->with('success', 'Perubahan disimpan.');
    }

    public function destroy(Computer $computer)
    {
        $computer->delete();

        return redirect()->route('computers.index')->with('success', 'Komputer dihapus.');
    }

    // Tombol cepat untuk mengganti status tersedia/digunakan.
    public function status(Computer $computer)
    {
        $computer->update([
            'status' => $computer->status === 'tersedia' ? 'digunakan' : 'tersedia',
        ]);

        return back()->with('success', "Status {$computer->nama} diubah.");
    }

    private function validasi(Request $request, ?Computer $computer = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:50', Rule::unique('computers')->ignore($computer)],
            'spesifikasi' => 'required|string|max:255',
            'harga_per_jam' => 'required|integer|min:0|max:1000000',
            'status' => 'required|in:tersedia,digunakan',
        ]);
    }
}
