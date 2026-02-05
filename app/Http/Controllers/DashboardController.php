<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function admin()
    {
        $totalWarga = Warga::count();
        $lakiLaki = Warga::where('jenis_kelamin', 'L')->count();
        $perempuan = Warga::where('jenis_kelamin', 'P')->count();

        return view('dashboard_admin', compact(
            'totalWarga',
            'lakiLaki',
            'perempuan',
        ));
    }
}
