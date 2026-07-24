<?php
namespace App\Controllers;
use App\Models\MahasiswaModel;

class Crud extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new MahasiswaModel();
    }

    public function index()
    {
        $data['mahasiswa'] = $this->model->findAll();
        return view('layout/template', ['content' => 'CRUD/view', 'mahasiswa' => $data['mahasiswa']]);
    }

    public function tambah()
    {
        return view('layout/template', ['content' => 'CRUD/upload']);
    }
    
    public function edit($nim)
    {
        $data['mahasiswa'] = $this->model->where('nim', $nim)->first();
        return view('layout/template', ['content' => 'CRUD/edit', 'mahasiswa' => $data['mahasiswa']]);
    }
    public function simpan()
    {
        $data = [
            'nim'             => $this->request->getPost('nim'),
            'nama'            => $this->request->getPost('nama'),
            'prodi'           => $this->request->getPost('prodi'),
            'universitas'     => $this->request->getPost('universitas'),
            'nomor_handphone' => $this->request->getPost('nomor_handphone'),
        ];

        if (!$this->model->insert($data)) {
            dd($this->model->errors());
        }

        return redirect()->to('/crud');
    }

    public function update($nim)
    {
        $data = [
            'nim'             => $this->request->getPost('nim'),
            'nama'            => $this->request->getPost('nama'),
            'prodi'           => $this->request->getPost('prodi'),
            'universitas'     => $this->request->getPost('universitas'),
            'nomor_handphone' => $this->request->getPost('nomor_handphone'),
        ];

        $this->model->update($nim, $data);
        return redirect()->to('/crud');
    }

    public function hapus($nim)
    {
        $this->model->delete($nim);
        return redirect()->to('/crud');
    }
}