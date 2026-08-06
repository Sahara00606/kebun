<?php

namespace App\Controllers;

use App\Models\KebunModel;
use App\Models\HasilPanenModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $kebunModel = new KebunModel();
        $panenModel = new HasilPanenModel();

        // Total kebun
        $totalKebun = $kebunModel->countAll();

        // Total luas lahan (jumlah dari semua kebun)
        $totalLuas = $kebunModel->selectSum('luas_lahan')->get()->getRow('luas_lahan') ?? 0;

        // Total produksi bulan ini (kg)
        $bulanIni = date('Y-m');
        $totalProduksiBulanIni = $panenModel
            ->selectSum('jumlah_panen')
            ->where("DATE_FORMAT(tanggal_panen, '%Y-%m')", $bulanIni)
            ->get()
            ->getRow('jumlah_panen') ?? 0;

        // Data grafik hasil panen 6 bulan terakhir (total per bulan)
        $grafik = $panenModel
            ->select("DATE_FORMAT(tanggal_panen, '%Y-%m') as bulan, SUM(jumlah_panen) as total")
            ->where('tanggal_panen >=', date('Y-m-d', strtotime('-5 months', strtotime(date('Y-m-01')))))
            ->groupBy('bulan')
            ->orderBy('bulan', 'ASC')
            ->findAll();

        $labelGrafik = [];
        $dataGrafik  = [];
        foreach ($grafik as $row) {
            $labelGrafik[] = $row['bulan'];
            $dataGrafik[]  = (float) $row['total'];
        }

        $data = [
            'totalKebun'            => $totalKebun,
            'totalLuas'             => $totalLuas,
            'totalProduksiBulanIni' => $totalProduksiBulanIni,
            'labelGrafik'           => $labelGrafik,
            'dataGrafik'            => $dataGrafik,
        ];

        return view('dashboard/index', $data);
    }
}
