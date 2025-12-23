<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Absensi;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $semuaAbsensi = Absensi::whereDate('tanggal', $today)->get();

        $belumAbsen = User::whereNotIn('id', function ($query) use ($today) {
            $query->select('user_id')
                  ->from('absensis')
                  ->whereDate('tanggal', $today);
        })->get();

        return view('dashboard', compact('semuaAbsensi', 'belumAbsen'));
    }
}