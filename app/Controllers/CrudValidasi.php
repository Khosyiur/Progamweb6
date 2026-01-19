<?php

namespace App\Controllers;

use App\Models\UserModel;

class CrudValidasi extends BaseController
{
    protected $user;

    public function __construct()
    {
        $this->user = new UserModel();
    }

    // Tampilkan data
    public function index()
    {
        return view('index_validasi', [
            'user' => $this->user->findAll()
        ]);
    }

    // Form tambah
    public function tambah()
    {
        return view('tambah_validasi');
    }

    // Simpan data (VALIDASI + INPUT TIDAK HILANG)
    public function simpan()
    {
        $rules = [
            'nama' => [
                'rules'  => 'required|min_length[3]',
                'errors' => [
                    'required'   => 'Nama wajib diisi',
                    'min_length' => 'Nama minimal 3 karakter yaa'
                ]
            ],
            'alamat' => [
                'rules'  => 'required',
                'errors' => [
                    'required' => 'Alamat wajib diisi yaa'
                ]
            ],
            'pekerjaan' => [
                'rules'  => 'required',
                'errors' => [
                    'required' => 'Pekerjaan wajib diisi yaa'
                ]
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->user->insert([
            'nama'      => $this->request->getPost('nama'),
            'alamat'    => $this->request->getPost('alamat'),
            'pekerjaan' => $this->request->getPost('pekerjaan'),
        ]);

        return redirect()->to(base_url('crud-validasi'));
    }

    // Form edit
    public function edit($id)
    {
        return view('edit_validasi', [
            'user' => $this->user->find($id)
        ]);
    }

    // Update data (VALIDASI)
    public function update($id)
    {
        $rules = [
            'nama'      => 'required|min_length[3]',
            'alamat'    => 'required',
            'pekerjaan' => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->user->update($id, [
            'nama'      => $this->request->getPost('nama'),
            'alamat'    => $this->request->getPost('alamat'),
            'pekerjaan' => $this->request->getPost('pekerjaan'),
        ]);

        return redirect()->to(base_url('crud-validasi'));
    }

    // Hapus data
    public function delete($id)
    {
        $this->user->delete($id);
        return redirect()->to(base_url('crud-validasi'));
    }
}
