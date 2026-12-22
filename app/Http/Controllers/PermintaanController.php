<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\Permintaan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PermintaanController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $permintaans = Permintaan::with(['kendaraan', 'user'])
            ->when($user->role !== 'admin', fn ($q) => $q->where('user_id', $user->id))
            ->latest('id')
            ->get();

        $kendaraans = Kendaraan::orderBy('kode')->get();

        return view('permintaan.index', compact('permintaans', 'kendaraans', 'user'));
    }

    public function store(Request $request)
    {
        abort_if($request->user()->role === 'admin', 403);

        $data = $request->validate([
            'kendaraan_id' => ['required', 'integer', 'exists:kendaraans,id'],
            'catatan' => ['required', 'string', 'max:200'],
        ]);

        $permintaan = new Permintaan();
        $permintaan->kode = 'PJ' . strtoupper(Str::random(6));
        $permintaan->user_id = $request->user()->id;   // dari session
        $permintaan->kendaraan_id = $data['kendaraan_id'];
        $permintaan->catatan = $data['catatan'];
        $permintaan->status = 'menunggu';              // ditetapkan server
        $permintaan->save();

        return redirect()->route('permintaan.index')->with('sukses', 'Permintaan terkirim.');
    }

    public function show(Request $request, Permintaan $permintaan)
    {
        $user = $request->user();
        abort_unless($user->role === 'admin' || $permintaan->user_id == $user->id, 403);

        return view('permintaan.show', compact('permintaan', 'user'));
    }

    public function batal(Request $request, Permintaan $permintaan)
    {
        abort_unless($permintaan->user_id == $request->user()->id, 403);

        $this->ubahJikaMenunggu($permintaan, ['status' => 'dibatalkan']);

        return redirect()->route('permintaan.index')->with('sukses', 'Permintaan dibatalkan.');
    }

    public function putusan(Request $request, Permintaan $permintaan)
    {
        abort_unless($request->user()->role === 'admin', 403);

        $data = $request->validate([
            'status' => ['required', 'in:disetujui,ditolak'],
            'catatan_admin' => ['required', 'string', 'max:200'],
        ]);

        $this->ubahJikaMenunggu($permintaan, $data);

        return redirect()->route('permintaan.index')->with('sukses', 'Keputusan disimpan.');
    }

    // Hanya status "menunggu" yang boleh diubah.
    private function ubahJikaMenunggu(Permintaan $permintaan, array $nilai): void
    {
        $jumlah = Permintaan::whereKey($permintaan->id)
            ->where('status', 'menunggu')
            ->update($nilai);

        abort_if($jumlah === 0, 409, 'Permintaan sudah final.');
    }
}