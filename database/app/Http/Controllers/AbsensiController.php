<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AbsensiController extends Controller
{
    public function store(Request $request)
    {
        $userId = Auth::id();
        $today = Carbon::today()->toDateString();
        $currentTime = Carbon::now()->format('H:i:s');

        // 1. Cek jika dia memilih Sakit/Izin/Telat
        if (in_array($request->status, ['Sakit', 'Izin', 'Telat'])) {
            Absensi::create([
                'user_id' => $userId,
                'tanggal' => $today,
                'status' => $request->status,
                'keterangan' => $request->keterangan, // Wajib diisi dari form
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
            ]);
            return back()->with('success', 'Data ketidakhadiran berhasil dikirim');
        }

        // 2. Logika Absen MASUK
        if ($request->status == 'Masuk') {
            if (Absensi::sudahMasuk($userId)) {
                return back()->with('error', 'Anda sudah absen masuk hari ini!');
            }

            Absensi::create([
                'user_id' => $userId,
                'tanggal' => $today,
                'jam_masuk' => $currentTime,
                'status' => 'Masuk',
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
            ]);
            return back()->with('success', 'Berhasil absen masuk!');
        }

        // 3. Logika Absen PULANG
        if ($request->status == 'Pulang') {
            if (!Absensi::sudahMasuk($userId)) {
                return back()->with('error', 'Anda belum absen masuk!');
            }
            if (Absensi::sudahPulang($userId)) {
                return back()->with('error', 'Anda sudah absen pulang hari ini!');
            }

            // Update baris yang sama (mengisi jam_pulang)
            Absensi::where('user_id', $userId)
                ->where('tanggal', $today)
                ->update([
                    'jam_pulang' => $currentTime,
                    'status' => 'Pulang'
                ]);
            return back()->with('success', 'Berhasil absen pulang. Hati-hati di jalan!');
        }
    }
}