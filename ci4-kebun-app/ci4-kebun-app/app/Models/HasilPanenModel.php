<?php

namespace App\Models;

use CodeIgniter\Model;

class HasilPanenModel extends Model
{
    protected $table         = 'hasil_panen';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'kebun_id', 'blok_id', 'jumlah_panen', 'tanggal_panen',
    ];
    protected $useTimestamps = false;

    protected $validationRules = [
        'kebun_id'      => 'required|numeric',
        'blok_id'       => 'required|numeric',
        'jumlah_panen'  => 'required|numeric',
        'tanggal_panen' => 'required|valid_date',
    ];

    // Ambil data panen beserta nama kebun & nama blok (join)
    public function getPanenWithRelasi()
    {
        return $this->select('hasil_panen.*, kebun.nama_kebun, kebun.kode_kebun, blok_kebun.nama_blok, blok_kebun.kode_blok')
            ->join('kebun', 'kebun.id = hasil_panen.kebun_id')
            ->join('blok_kebun', 'blok_kebun.id = hasil_panen.blok_id')
            ->orderBy('hasil_panen.tanggal_panen', 'DESC')
            ->findAll();
    }
}
