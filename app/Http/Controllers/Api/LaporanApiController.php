<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LaporanApiController extends Controller
{
    public function index(Request $request)
    {
        return response()->json(
            Laporan::where('user_id', $request->user()->id)->get()
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'lokasi_sensor_id' => 'required',
            'ketinggian_air' => 'required|integer',
            'status_risiko' => 'required',
            'deskripsi' => 'required',
            'foto_bukti' => 'nullable|file|mimes:jpg,png'
        ]);

        if ($request->hasFile('foto_bukti')) {
            $data['foto_bukti'] = $request->file('foto_bukti')
                ->store('laporan', 'public');
        }

        $data['user_id'] = $request->user()->id;

        return response()->json(
            Laporan::create($data),
            201
        );
    }

    public function destroy(Laporan $laporan)
    {
        if ($laporan->foto_bukti) {
            Storage::disk('public')->delete($laporan->foto_bukti);
        }

        $laporan->delete();

        return response()->json([
            'message' => 'Laporan dihapus'
        ]);
    }
}
