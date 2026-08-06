<?php

namespace App\Controllers;

use App\Models\HasilPanenModel;
use App\Models\KebunModel;
use App\Models\BlokKebunModel;

class HasilPanen extends BaseController
{
    protected $panenModel;
    protected $kebunModel;
    protected $blokModel;

    public function __construct()
    {
        $this->panenModel = new HasilPanenModel();
        $this->kebunModel = new KebunModel();
        $this->blokModel  = new BlokKebunModel();
    }

    public function index()
    {
        $data['title'] = 'Data Hasil Panen';
        $data['panen'] = $this->panenModel->getPanenWithRelasi();

        return view('panen/index', $data);
    }

    public function tambah()
    {
        $data['title']     = 'Tambah Data Hasil Panen';
        $data['panen']     = null;
        $data['listKebun'] = $this->kebunModel->orderBy('nama_kebun', 'ASC')->findAll();
        $data['listBlok']  = $this->blokModel->orderBy('nama_blok', 'ASC')->findAll();

        return view('panen/form', $data);
    }

    public function simpan()
    {
        if (! $this->validate($this->panenModel->validationRules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->panenModel->save([
            'kebun_id'      => $this->request->getPost('kebun_id'),
            'blok_id'       => $this->request->getPost('blok_id'),
            'jumlah_panen'  => $this->request->getPost('jumlah_panen'),
            'tanggal_panen' => $this->request->getPost('tanggal_panen'),
        ]);

        return redirect()->to('/panen')->with('success', 'Data hasil panen berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data['title']     = 'Edit Data Hasil Panen';
        $data['panen']     = $this->panenModel->find($id);
        $data['listKebun'] = $this->kebunModel->orderBy('nama_kebun', 'ASC')->findAll();
        $data['listBlok']  = $this->blokModel->orderBy('nama_blok', 'ASC')->findAll();

        if (! $data['panen']) {
            return redirect()->to('/panen')->with('error', 'Data tidak ditemukan.');
        }

        return view('panen/form', $data);
    }

    public function update($id)
    {
        $panenLama = $this->panenModel->find($id);
        if (! $panenLama) {
            return redirect()->to('/panen')->with('error', 'Data tidak ditemukan.');
        }

        if (! $this->validate($this->panenModel->validationRules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'id'            => $id,
            'kebun_id'      => $this->request->getPost('kebun_id'),
            'blok_id'       => $this->request->getPost('blok_id'),
            'jumlah_panen'  => $this->request->getPost('jumlah_panen'),
            'tanggal_panen' => $this->request->getPost('tanggal_panen'),
        ];

        if ($this->panenModel->skipValidation(true)->update($id, $data) === false) {
            return redirect()->back()->withInput()->with('errors', ['Gagal memperbarui data hasil panen.']);
        }

        return redirect()->to('/panen')->with('success', 'Data hasil panen berhasil diperbarui.');
    }

    public function hapus($id)
    {
        $this->panenModel->delete($id);
        return redirect()->to('/panen')->with('success', 'Data hasil panen berhasil dihapus.');
    }
}
