<?php

namespace App\Controllers;

use App\Models\KebunModel;

class Kebun extends BaseController
{
    protected $kebunModel;

    public function __construct()
    {
        $this->kebunModel = new KebunModel();
    }

    public function index()
    {
        $data['title'] = 'Data Kebun';
        $data['kebun'] = $this->kebunModel->orderBy('id', 'DESC')->findAll();

        return view('kebun/index', $data);
    }

    public function tambah()
    {
        $data['title'] = 'Tambah Data Kebun';
        $data['kebun'] = null;

        return view('kebun/form', $data);
    }

    public function simpan()
    {
        $rules = $this->kebunModel->validationRules;
        $rules['kode_kebun'] = 'required|is_unique[kebun.kode_kebun]';

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->kebunModel->save([
            'kode_kebun'  => $this->request->getPost('kode_kebun'),
            'nama_kebun'  => $this->request->getPost('nama_kebun'),
            'lokasi'      => $this->request->getPost('lokasi'),
            'luas_lahan'  => $this->request->getPost('luas_lahan'),
            'tahun_tanam' => $this->request->getPost('tahun_tanam'),
            'keterangan'  => $this->request->getPost('keterangan'),
        ]);

        return redirect()->to('/kebun')->with('success', 'Data kebun berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data['title'] = 'Edit Data Kebun';
        $data['kebun'] = $this->kebunModel->find($id);

        if (! $data['kebun']) {
            return redirect()->to('/kebun')->with('error', 'Data tidak ditemukan.');
        }

        return view('kebun/form', $data);
    }

    public function update($id)
    {
        $kebunLama = $this->kebunModel->find($id);
        if (! $kebunLama) {
            return redirect()->to('/kebun')->with('error', 'Data tidak ditemukan.');
        }

        $rules = [
            'kode_kebun'  => "required|is_unique[kebun.kode_kebun,id,{$id}]",
            'nama_kebun'  => 'required|min_length[3]',
            'lokasi'      => 'required',
            'luas_lahan'  => 'required|numeric',
            'tahun_tanam' => 'required|numeric',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'id'          => $id,
            'kode_kebun'  => $this->request->getPost('kode_kebun'),
            'nama_kebun'  => $this->request->getPost('nama_kebun'),
            'lokasi'      => $this->request->getPost('lokasi'),
            'luas_lahan'  => $this->request->getPost('luas_lahan'),
            'tahun_tanam' => $this->request->getPost('tahun_tanam'),
            'keterangan'  => $this->request->getPost('keterangan'),
        ];

        if ($this->kebunModel->skipValidation(true)->update($id, $data) === false) {
            return redirect()->back()->withInput()->with('errors', ['Gagal memperbarui data kebun.']);
        }

        return redirect()->to('/kebun')->with('success', 'Data kebun berhasil diperbarui.');
    }

    public function hapus($id)
    {
        $this->kebunModel->delete($id);
        return redirect()->to('/kebun')->with('success', 'Data kebun berhasil dihapus.');
    }
}
