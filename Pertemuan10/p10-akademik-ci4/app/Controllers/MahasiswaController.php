<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MahasiswaModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class MahasiswaController extends BaseController
{
    private function validationRules(?int $ignoreId = null): array
    {
        $nimUnique = $ignoreId
            ? "is_unique[mahasiswa.nim,id,{$ignoreId}]"
            : 'is_unique[mahasiswa.nim]';
        $emailUnique = $ignoreId
            ? "is_unique[mahasiswa.email,id,{$ignoreId}]"
            : 'is_unique[mahasiswa.email]';

        return [
            'nim' => [
                'rules'  => "required|min_length[5]|max_length[20]|{$nimUnique}",
                'errors' => [
                    'required'   => 'NIM wajib diisi.',
                    'min_length' => 'NIM minimal 5 karakter.',
                    'max_length' => 'NIM maksimal 20 karakter.',
                    'is_unique'  => 'NIM sudah terdaftar.',
                ],
            ],
            'nama' => [
                'rules'  => 'required|min_length[3]|max_length[100]',
                'errors' => [
                    'required'   => 'Nama lengkap wajib diisi.',
                    'min_length' => 'Nama minimal 3 karakter.',
                ],
            ],
            'email' => [
                'rules'  => "required|valid_email|max_length[120]|{$emailUnique}",
                'errors' => [
                    'required'    => 'Email wajib diisi.',
                    'valid_email' => 'Format email tidak valid.',
                    'is_unique'   => 'Email sudah terdaftar.',
                ],
            ],
            'prodi' => [
                'rules'  => 'required|min_length[3]|max_length[100]',
                'errors' => [
                    'required' => 'Program studi wajib diisi.',
                ],
            ],
            'angkatan' => [
                'rules'  => 'required|integer|greater_than_equal_to[2015]|less_than_equal_to[2030]',
                'errors' => [
                    'required'              => 'Angkatan wajib diisi.',
                    'integer'               => 'Angkatan harus berupa tahun yang valid.',
                    'greater_than_equal_to' => 'Angkatan minimal 2015.',
                    'less_than_equal_to'    => 'Angkatan maksimal 2030.',
                ],
            ],
            'ipk' => [
                'rules'  => 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[4]',
                'errors' => [
                    'required'              => 'IPK wajib diisi.',
                    'numeric'               => 'IPK harus berupa angka.',
                    'greater_than_equal_to' => 'IPK minimal 0.00.',
                    'less_than_equal_to'    => 'IPK maksimal 4.00.',
                ],
            ],
        ];
    }

    public function index()
    {
        $model = new MahasiswaModel();
        $keyword = trim((string) $this->request->getGet('q'));
        $filterProdi = trim((string) $this->request->getGet('prodi'));

        $semuaMahasiswa = $model->findAll();
        $daftarProdi = array_values(array_unique(array_column($semuaMahasiswa, 'prodi')));
        sort($daftarProdi);

        $builder = new MahasiswaModel();
        if ($keyword !== '') {
            $builder->groupStart()
                ->like('nim', $keyword)
                ->orLike('nama', $keyword)
                ->groupEnd();
        }
        if ($filterProdi !== '') {
            $builder->where('prodi', $filterProdi);
        }

        $mahasiswa = $builder->orderBy('id', 'DESC')->findAll();

        $totalIpk = 0.0;
        $ipkTertinggi = 0.0;
        foreach ($mahasiswa as $m) {
            $nilaiIpk = (float) $m['ipk'];
            $totalIpk += $nilaiIpk;
            if ($nilaiIpk > $ipkTertinggi) {
                $ipkTertinggi = $nilaiIpk;
            }
        }
        $jumlahTampil = count($mahasiswa);

        $data = [
            'activeMenu'      => 'mahasiswa',
            'pageTitle'       => 'Data Mahasiswa',
            'mahasiswa'       => $mahasiswa,
            'daftarProdi'     => $daftarProdi,
            'keyword'         => $keyword,
            'filterProdi'     => $filterProdi,
            'jumlahMahasiswa' => count($semuaMahasiswa),
            'jumlahProdi'     => count($daftarProdi),
            'rataIpk'         => $jumlahTampil > 0 ? number_format($totalIpk / $jumlahTampil, 2) : '0.00',
            'ipkTertinggi'    => $jumlahTampil > 0 ? number_format($ipkTertinggi, 2) : '0.00',
        ];

        return view('mahasiswa/index', $data);
    }

    public function create()
    {
        return view('mahasiswa/create', [
            'activeMenu' => 'tambah',
            'pageTitle'  => 'Tambah Mahasiswa',
        ]);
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

        return view('mahasiswa/edit', [
            'activeMenu' => 'mahasiswa',
            'pageTitle'  => 'Edit Mahasiswa',
            'mahasiswa'  => $mahasiswa,
        ]);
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
        if (!$model->find($id)) {
            return redirect()->to('/mahasiswa')->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        $model->delete($id);
        return redirect()->to('/mahasiswa')->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}
