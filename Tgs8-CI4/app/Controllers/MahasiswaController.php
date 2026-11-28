<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;

class MahasiswaController extends BaseController
{
    protected $mahasiswaModel;

    public function __construct()
    {
        $this->mahasiswaModel = new MahasiswaModel();
    }

    public function index()
    {
        $data['mahasiswa'] = $this->mahasiswaModel->findAll();
        return view('mahasiswa/index', $data);
    }

    public function create()
    {
        return view('mahasiswa/create');
    }

    public function store()
    {
        $data = $this->request->getPost([
            'nim', 'nama', 'email', 'prodi',
            'angkatan', 'fakultas', 'kelas', 'ipk'
        ]);

        if (!$this->validate([
            'nim' => 'required|min_length[5]|max_length[15]|is_unique[mahasiswa.nim]',
            'nama' => 'required|max_length[100]',
            'email' => 'required|valid_email|is_unique[mahasiswa.email]',
            'prodi' => 'required|max_length[80]',
            'angkatan' => 'required|exact_length[4]|numeric',
            'fakultas' => 'required|max_length[50]',
            'kelas' => 'required|max_length[10]',
            'ipk' => 'required|decimal|greater_than_equal_to[0]|less_than_equal_to[4]'
        ])) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->mahasiswaModel->insert($data);

        return redirect()->to('/mahasiswa')
            ->with('success', 'Mahasiswa berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $mahasiswa = $this->mahasiswaModel->find($id);

        if (!$mahasiswa) {
            return redirect()->to('/mahasiswa');
        }

        return view('mahasiswa/edit', ['mahasiswa' => $mahasiswa]);
    }

    public function update($id)
    {
        $mahasiswa = $this->mahasiswaModel->find($id);

        if (!$mahasiswa) {
            return redirect()->to('/mahasiswa');
        }

        $data = $this->request->getPost([
            'nim', 'nama', 'email', 'prodi',
            'angkatan', 'fakultas', 'kelas', 'ipk'
        ]);

        $rules = [
            'nim' => "required|min_length[5]|max_length[15]|is_unique[mahasiswa.nim,id,$id]",
            'nama' => 'required|max_length[100]',
            'email' => "required|valid_email|is_unique[mahasiswa.email,id,$id]",
            'prodi' => 'required|max_length[80]',
            'angkatan' => 'required|exact_length[4]|numeric',
            'fakultas' => 'required|max_length[50]',
            'kelas' => 'required|max_length[10]',
            'ipk' => 'required|decimal|greater_than_equal_to[0]|less_than_equal_to[4]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->mahasiswaModel->update($id, $data);

        return redirect()->to('/mahasiswa')
            ->with('success', 'Mahasiswa berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->mahasiswaModel->delete($id);

        return redirect()->to('/mahasiswa')
            ->with('success', 'Mahasiswa berhasil dihapus.');
    }
}