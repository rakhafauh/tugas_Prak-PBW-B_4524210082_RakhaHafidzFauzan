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
                    'min_length' => 'NIM minimal terdiri dari 5 karakter.',
                    'max_length' => 'NIM maksimal 20 karakter.',
                    'is_unique'  => 'NIM sudah terdaftar di database.',
                ],
            ],
            'nama' => [
                'rules'  => 'required|min_length[3]|max_length[100]',
                'errors' => [
                    'required'   => 'Nama lengkap wajib diisi.',
                    'min_length' => 'Nama minimal 3 karakter.',
                    'max_length' => 'Nama maksimal 100 karakter.',
                ],
            ],
            'email' => [
                'rules'  => "required|valid_email|max_length[120]|{$emailUnique}",
                'errors' => [
                    'required'    => 'Email wajib diisi.',
                    'valid_email' => 'Format alamat email tidak valid.',
                    'is_unique'   => 'Email sudah digunakan oleh mahasiswa lain.',
                ],
            ],
            'prodi' => [
                'rules'  => 'required|min_length[3]|max_length[100]',
                'errors' => [
                    'required'   => 'Program studi wajib diisi.',
                    'min_length' => 'Program studi minimal 3 karakter.',
                ],
            ],
            'angkatan' => [
                'rules'  => 'required|integer|greater_than_equal_to[2015]|less_than_equal_to[2030]',
                'errors' => [
                    'required'              => 'Tahun angkatan wajib diisi.',
                    'integer'               => 'Angkatan harus berupa angka tahun.',
                    'greater_than_equal_to' => 'Angkatan minimal tahun 2015.',
                    'less_than_equal_to'    => 'Angkatan maksimal tahun 2030.',
                ],
            ],
            'ipk' => [
                'rules'  => 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[4]',
                'errors' => [
                    'required'              => 'IPK wajib diisi.',
                    'numeric'               => 'IPK harus berupa angka desimal.',
                    'greater_than_equal_to' => 'IPK tidak boleh kurang dari 0.00.',
                    'less_than_equal_to'    => 'IPK tidak boleh lebih dari 4.00.',
                ],
            ],
        ];
    }

    public function index()
    {
        $model = new MahasiswaModel();
        $data['mahasiswa'] = $model->orderBy('id', 'DESC')->findAll();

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
        if (!$model->find($id)) {
            return redirect()->to('/mahasiswa')->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        $model->delete($id);
        return redirect()->to('/mahasiswa')->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}
