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

        $jumlahMahasiswa = $model->countAllResults();
        $jumlahDosen = $db->tableExists('dosen') ? $db->table('dosen')->countAllResults() : 25;
        $jumlahMK = $db->tableExists('mata_kuliah') ? $db->table('mata_kuliah')->countAllResults() : 40;
        $jumlahKRS = $db->tableExists('krs') ? $db->table('krs')->countAllResults() : 350;

        $data = [
            'jumlahMahasiswa' => $jumlahMahasiswa > 0 ? $jumlahMahasiswa : 120,
            'jumlahDosen'     => $jumlahDosen > 0 ? $jumlahDosen : 25,
            'jumlahMK'        => $jumlahMK > 0 ? $jumlahMK : 40,
            'jumlahKRS'       => $jumlahKRS > 0 ? $jumlahKRS : 350,
            'mahasiswaTerbaru' => $model->orderBy('ipk', 'DESC')->findAll(5),
        ];

        return view('dashboard', $data);
    }
}
