<?php

namespace App\Controllers;

use App\Models\UserModel;

class Crud extends BaseController
{
    protected $user;

    public function __construct()
    {
        $this->user = new UserModel();
    }

    // Tampilkan data
    public function index()
    {
        return view('index', [
            'user' => $this->user->findAll()
        ]);
    }

    // Form tambah
    public function tambah()
    {
        return view('tambah');
    }

    // Simpan data (TANPA validasi)
    public function simpan()
    {
        $this->user->insert([
            'nama'      => $this->request->getPost('nama'),
            'alamat'    => $this->request->getPost('alamat'),
            'pekerjaan' => $this->request->getPost('pekerjaan'),
        ]);

        return redirect()->to(base_url('crud'));
    }

    // Form edit
    public function edit($id)
    {
        return view('edit', [
            'user' => $this->user->find($id)
        ]);
    }

    // Update data
    public function update($id)
    {
        $this->user->update($id, [
            'nama'      => $this->request->getPost('nama'),
            'alamat'    => $this->request->getPost('alamat'),
            'pekerjaan' => $this->request->getPost('pekerjaan'),
        ]);

        return redirect()->to(base_url('crud'));
    }

    // Hapus data
    public function delete($id)
    {
        $this->user->delete($id);
        return redirect()->to(base_url('crud'));
    }
}
