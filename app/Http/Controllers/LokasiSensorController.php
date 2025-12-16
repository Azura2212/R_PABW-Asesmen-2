<?php

namespace App\Http\Controllers;

use App\Models\LokasiSensor;
use Illuminate\Http\Request;

class LokasiSensorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $lokasi = LokasiSensor::all();
    return view('lokasi.index', compact('lokasi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
          return view('lokasi.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'nama_lokasi' => 'required',
        'kecamatan' => 'required'
    ]);

    LokasiSensor::create($request->all());
    return redirect()->route('lokasi.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(LokasiSensor $lokasiSensor)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(LokasiSensor $lokasiSensor)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, LokasiSensor $lokasiSensor)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LokasiSensor $lokasiSensor)
    {
        //
    }
}
