<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Siswa;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->requireRole(['admin']);
    }

    public function index(): void
    {
        $this->view('dashboard.index', [
            'title'         => 'Dashboard',
            'totalSiswa'    => Siswa::count(),
            'totalGuru'     => Guru::count(),
            'totalKelas'    => Kelas::count(),
            'totalMapel'    => MataPelajaran::count(),
            'totalJurusan'  => Jurusan::count(),
            'totalJadwal'   => Jadwal::count(),
            'recentSiswa'   => Siswa::latest(6),
            'recentJadwal'  => Jadwal::latest(6),
        ]);
    }
}
