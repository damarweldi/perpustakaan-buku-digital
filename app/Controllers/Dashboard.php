<?php

namespace App\Controllers;

use App\Models\BukuModel;

class Dashboard extends BaseController
{
    protected BukuModel $bukuModel;

    public function __construct()
    {
        $this->bukuModel = new BukuModel();
    }

    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $totalBuku = $this->bukuModel->countAll();

        $bukuDenganPdf = $this->bukuModel
            ->where('file_buku IS NOT NULL')
            ->where('file_buku !=', '')
            ->countAllResults();

        $totalKategori = $this->bukuModel
            ->select('kategori')
            ->where('kategori IS NOT NULL')
            ->where('kategori !=', '')
            ->distinct()
            ->countAllResults();

        $totalPenulis = $this->bukuModel
            ->select('penulis')
            ->where('penulis IS NOT NULL')
            ->where('penulis !=', '')
            ->distinct()
            ->countAllResults();

        $bukuTerbaru = $this->bukuModel
            ->orderBy('id', 'DESC')
            ->findAll(5);

        return view('dashboard/index', [
            'title' => 'Dashboard',
            'totalBuku' => $totalBuku,
            'bukuDenganPdf' => $bukuDenganPdf,
            'totalKategori' => $totalKategori,
            'totalPenulis' => $totalPenulis,
            'bukuTerbaru' => $bukuTerbaru,
        ]);
    }
}