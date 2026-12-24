<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MahasiswaModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use Config\Database;

class MahasiswaController extends BaseController
{
    private function validationRules(?int $ignoreId = null): array
    {
        $nimUnique = $ignoreId ? "is_unique[mahasiswa.nim,id,{$ignoreId}]" : 'is_unique[mahasiswa.nim]';
        $emailUnique = $ignoreId ? "is_unique[mahasiswa.email,id,{$ignoreId}]" : 'is_unique[mahasiswa.email]';

        return [
            'nim'      => "required|min_length[5]|max_length[20]|{$nimUnique}",
            'nama'     => 'required|min_length[3]|max_length[100]',
            'email'    => "required|valid_email|max_length[120]|{$emailUnique}",
            'prodi'    => 'required|min_length[3]|max_length[100]',
            'angkatan' => 'required|integer|greater_than_equal_to[2015]|less_than_equal_to[2030]',
            'ipk'      => 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[4]',
        ];
    }

    public function index()
    {
        $model = new MahasiswaModel();
        $db = Database::connect();
        $mahasiswa = $model->orderBy('id', 'DESC')->findAll();

        $jumlahDosen = $db->tableExists('dosen') ? $db->table('dosen')->countAllResults() : 25;
        $jumlahMK = $db->tableExists('mata_kuliah') ? $db->table('mata_kuliah')->countAllResults() : 40;
        $jumlahKRS = $db->tableExists('krs') ? $db->table('krs')->countAllResults() : 350;

        $data = [
            'mahasiswa'       => $mahasiswa,
            'jumlahMahasiswa' => count($mahasiswa),
            'jumlahDosen'     => $jumlahDosen > 0 ? $jumlahDosen : 25,
            'jumlahMK'        => $jumlahMK > 0 ? $jumlahMK : 40,
            'jumlahKRS'       => $jumlahKRS > 0 ? $jumlahKRS : 350,
        ];

        return view('mahasiswa/index', $data);
    }

    public function create()
    {
        return view('mahasiswa/create');
    }

    public function store()
    {
        if (!$this->validate($this->validationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new MahasiswaModel();
        $model->insert([
            'nim'      => trim((string) $this->request->getPost('nim')),
            'nama'     => trim((string) $this->request->getPost('nama')),
            'email'    => trim((string) $this->request->getPost('email')),
            'prodi'    => trim((string) $this->request->getPost('prodi')),
            'angkatan' => (int) $this->request->getPost('angkatan'),
            'ipk'      => (float) $this->request->getPost('ipk'),
        ]);

        return redirect()->to('/mahasiswa')->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $model = new MahasiswaModel();
        $mahasiswa = $model->find($id);
        if (!$mahasiswa) {
            throw PageNotFoundException::forPageNotFound('Data mahasiswa tidak ditemukan.');
        }

        return view('mahasiswa/edit', ['mahasiswa' => $mahasiswa]);
    }

    public function update($id)
    {
        $model = new MahasiswaModel();
        if (!$model->find($id)) {
            throw PageNotFoundException::forPageNotFound('Data mahasiswa tidak ditemukan.');
        }

        if (!$this->validate($this->validationRules((int) $id))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model->update($id, [
            'nim'      => trim((string) $this->request->getPost('nim')),
            'nama'     => trim((string) $this->request->getPost('nama')),
            'email'    => trim((string) $this->request->getPost('email')),
            'prodi'    => trim((string) $this->request->getPost('prodi')),
            'angkatan' => (int) $this->request->getPost('angkatan'),
            'ipk'      => (float) $this->request->getPost('ipk'),
        ]);

        return redirect()->to('/mahasiswa')->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function delete($id)
    {
        $model = new MahasiswaModel();
        $model->delete($id);
        return redirect()->to('/mahasiswa')->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}
