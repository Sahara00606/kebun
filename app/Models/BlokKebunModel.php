<?php

namespace App\Models;

use CodeIgniter\Model;

class BlokKebunModel extends Model
{
    protected $table         = 'blok_kebun';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'kebun_id', 'kode_blok', 'nama_blok', 'luas_blok', 'jumlah_pohon', 'status_blok',
    ];
    protected $useTimestamps = false;

    protected $validationRules = [
        'kebun_id'     => 'required|numeric',
        'kode_blok'    => 'required|is_unique[blok_kebun.kode_blok,id,{id}]',
        'nama_blok'    => 'required',
        'luas_blok'    => 'required|numeric',
        'jumlah_pohon' => 'required|numeric',
        'status_blok'  => 'required',
    ];

    protected $validationMessages = [
        'kode_blok' => [
            'is_unique' => 'Kode blok sudah digunakan, silakan gunakan kode lain.',
        ],
    ];

    // Ambil data blok beserta nama kebunnya (join)
    public function getBlokWithKebun()
    {
        return $this->select('blok_kebun.*, kebun.nama_kebun')
            ->join('kebun', 'kebun.id = blok_kebun.kebun_id')
            ->orderBy('blok_kebun.id', 'DESC')
            ->findAll();
    }
}
