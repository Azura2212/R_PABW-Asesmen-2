<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\LokasiSensor;

class Laporan extends Model
{
    protected $fillable = [
    'user_id',
    'lokasi_sensor_id',
    'ketinggian_air',
    'status_risiko',
    'deskripsi',
    'foto_bukti'
];

public function user()
{
    return $this->belongsTo(User::class);
}

public function lokasiSensor()
{
    return $this->belongsTo(LokasiSensor::class);
}
}
