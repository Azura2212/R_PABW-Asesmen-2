<?php

namespace App\Modules\Laporan\Controllers;

use App\Models\Laporan;
use App\Models\LokasiSensor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;

class LaporanController extends Controller
{
    public function index()
    {
        if (Auth::user()->role === 'admin') {
            $laporan = Laporan::with('user', 'lokasiSensor')->get();
        } else {
            $laporan = Laporan::with('lokasiSensor')
                ->where('user_id', Auth::id())
                ->get();
        }

        return view('Laporan.Views.index', compact('laporan'));

    }

    public function create()
    {
        $lokasi = LokasiSensor::all();
        return view('Laporan.Views.create', compact('lokasi'));

    }

    public function store(Request $request)
    {
        $request->validate([
            'lokasi_sensor_id' => 'required',
            'ketinggian_air' => 'required|integer',
            'status_risiko' => 'required',
            'deskripsi' => 'required',
            'foto_bukti' => 'nullable|mimes:jpg,png,pdf'
        ]);

        $path = null;
        if ($request->hasFile('foto_bukti')) {
            $path = $request->file('foto_bukti')->store('laporan', 'public');
        }

        Laporan::create([
            'user_id' => Auth::id(),
            'lokasi_sensor_id' => $request->lokasi_sensor_id,
            'ketinggian_air' => $request->ketinggian_air,
            'status_risiko' => $request->status_risiko,
            'deskripsi' => $request->deskripsi,
            'foto_bukti' => $path
        ]);

        return redirect()->route('laporan.index');
    }

    public function destroy(Request $request, Laporan $laporan)
{
    $user = $request->user(); // DI SINI user sudah terikat auth middleware

    if ($user->role !== 'admin') {
        return response()->json([
            'message' => 'Forbidden'
        ], 403);
    }

    if ($laporan->foto_bukti) {
        Storage::disk('public')->delete($laporan->foto_bukti);
    }

    $laporan->delete();

    return response()->json([
        'message' => 'Laporan berhasil dihapus'
    ]);
}


}
