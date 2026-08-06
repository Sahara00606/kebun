<?php

namespace App\Controllers;

use App\Models\BlokKebunModel;
use App\Models\KebunModel;

class BlokKebun extends BaseController
{
    protected $blokModel;
    protected $kebunModel;

    public function __construct()
    {
        $this->blokModel  = new BlokKebunModel();
        $this->kebunModel = new KebunModel();
    }

    public function index()
    {
        $data['title'] = 'Data Blok Kebun';
        $data['blok']  = $this->blokModel->getBlokWithKebun();

        return view('blok/index', $data);
    }

    public function tambah()
    {
        $data['title'] = 'Tambah Data Blok Kebun';
        $data['blok']  = null;
        $data['listKebun'] = $this->kebunModel->orderBy('nama_kebun', 'ASC')->findAll();

        return view('blok/form', $data);
    }

    public function simpan()
    {
        $rules = $this->blokModel->validationRules;
        $rules['kode_blok'] = 'required|is_unique[blok_kebun.kode_blok]';

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->blokModel->save([
            'kebun_id'     => $this->request->getPost('kebun_id'),
            'kode_blok'    => $this->request->getPost('kode_blok'),
            'nama_blok'    => $this->request->getPost('nama_blok'),
            'luas_blok'    => $this->request->getPost('luas_blok'),
            'jumlah_pohon' => $this->request->getPost('jumlah_pohon'),
            'status_blok'  => $this->request->getPost('status_blok'),
        ]);

        return redirect()->to('/blok')->with('success', 'Data blok kebun berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data['title'] = 'Edit Data Blok Kebun';
        $data['blok']  = $this->blokModel->find($id);
        $data['listKebun'] = $this->kebunModel->orderBy('nama_kebun', 'ASC')->findAll();

        if (! $data['blok']) {
            return redirect()->to('/blok')->with('error', 'Data tidak ditemukan.');
        }

        return view('blok/form', $data);
    }

    public function update($id)
    {
        $blokLama = $this->blokModel->find($id);
        if (! $blokLama) {
            return redirect()->to('/blok')->with('error', 'Data tidak ditemukan.');
        }

        $rules = [
            'kebun_id'     => 'required|numeric',
            'kode_blok'    => "required|is_unique[blok_kebun.kode_blok,id,{$id}]",
            'nama_blok'    => 'required',
            'luas_blok'    => 'required|numeric',
            'jumlah_pohon' => 'required|numeric',
            'status_blok'  => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'id'           => $id,
            'kebun_id'     => $this->request->getPost('kebun_id'),
            'kode_blok'    => $this->request->getPost('kode_blok'),
            'nama_blok'    => $this->request->getPost('nama_blok'),
            'luas_blok'    => $this->request->getPost('luas_blok'),
            'jumlah_pohon' => $this->request->getPost('jumlah_pohon'),
            'status_blok'  => $this->request->getPost('status_blok'),
        ];

        if ($this->blokModel->skipValidation(true)->update($id, $data) === false) {
            return redirect()->back()->withInput()->with('errors', ['Gagal memperbarui data blok kebun.']);
        }

        return redirect()->to('/blok')->with('success', 'Data blok kebun berhasil diperbarui.');
    }

    public function hapus($id)
    {
        $this->blokModel->delete($id);
        return redirect()->to('/blok')->with('success', 'Data blok kebun berhasil dihapus.');
    }
}
