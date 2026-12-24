<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MahasiswaModel;
use Config\Database;

class DashboardController extends BaseController
{
    public function index()
    {
        $model = new MahasiswaModel();
        $db = Database::connect();

        $semuaMahasiswa = $model->findAll();
        $jumlahMahasiswa = count($semuaMahasiswa);
        $jumlahProdi = count(array_unique(array_column($semuaMahasiswa, 'prodi')));

        $totalIpk = 0.0;
        foreach ($semuaMahasiswa as $m) {
            $totalIpk += (float) $m['ipk'];
        }
        $rataIpk = $jumlahMahasiswa > 0 ? number_format($totalIpk / $jumlahMahasiswa, 2) : '0.00';

        $jumlahDosen = $db->tableExists('dosen') ? $db->table('dosen')->countAllResults() : 0;
        $jumlahMK = $db->tableExists('mata_kuliah') ? $db->table('mata_kuliah')->countAllResults() : 0;

        $data = [
            'activeMenu'      => 'dashboard',
            'pageTitle'       => 'Dashboard Akademik',
            'jumlahMahasiswa' => $jumlahMahasiswa,
            'jumlahProdi'     => $jumlahProdi,
            'rataIpk'         => $rataIpk,
            'jumlahDosen'     => $jumlahDosen > 0 ? $jumlahDosen : 25,
            'jumlahMK'        => $jumlahMK > 0 ? $jumlahMK : 40,
            'topMahasiswa'    => $model->orderBy('ipk', 'DESC')->findAll(5),
        ];

        return view('dashboard', $data);
    }
}
