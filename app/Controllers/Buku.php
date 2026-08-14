<?php

namespace App\Controllers;

use App\Models\BukuModel;

class Buku extends BaseController
{
    protected BukuModel $bukuModel;

    public function __construct()
    {
        $this->bukuModel = new BukuModel();
    }

    private function auth()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
        return null;
    }

    public function index()
    {
        if ($redirect = $this->auth()) {
            return $redirect;
        }

        $keyword = trim((string) $this->request->getGet('keyword'));
        $builder = $this->bukuModel;

        if ($keyword !== '') {
            $builder->groupStart()
                ->like('judul', $keyword)
                ->orLike('penulis', $keyword)
                ->orLike('penerbit', $keyword)
                ->orLike('kategori', $keyword)
                ->groupEnd();
        }

        $data = [
            'title' => 'Data Buku',
            'keyword' => $keyword,
            'buku' => $builder->orderBy('id', 'DESC')->paginate(5),
            'pager' => $builder->pager,
        ];

        return view('buku/index', $data);
    }

    public function create()
    {
        if ($redirect = $this->auth()) {
            return $redirect;
        }

        return view('buku/create', ['title' => 'Tambah Buku']);
    }

    public function store()
{
    if ($redirect = $this->auth()) {
        return $redirect;
    }

    if (!$this->validate($this->rules())) {
        return redirect()->back()
            ->withInput()
            ->with('errors', $this->validator->getErrors());
    }

    $data = $this->bookData();

    $file = $this->request->getFile('file_buku');

    if ($file && $file->isValid() && !$file->hasMoved()) {

        if ($file->getExtension() !== 'pdf') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'File buku harus berformat PDF.');
        }

        $namaFile = $file->getRandomName();

        $file->move(
            FCPATH . 'uploads/buku',
            $namaFile
        );

        $data['file_buku'] = $namaFile;
    }

    $this->bukuModel->insert($data);

    return redirect()->to('/buku')
        ->with('success', 'Buku berhasil ditambahkan.');
}   

    public function edit(int $id)
    {
        if ($redirect = $this->auth()) {
            return $redirect;
        }

        $buku = $this->bukuModel->find($id);

        if (!$buku) {
            return redirect()->to('/buku')->with('error', 'Data buku tidak ditemukan.');
        }

        return view('buku/edit', [
            'title' => 'Edit Buku',
            'buku' => $buku,
        ]);
    }

public function update(int $id)
{
    if ($redirect = $this->auth()) {
        return $redirect;
    }

    if (!$this->validate($this->rules())) {
        return redirect()->back()
            ->withInput()
            ->with('errors', $this->validator->getErrors());
    }

    $buku = $this->bukuModel->find($id);

    if (!$buku) {
        return redirect()->to('/buku')
            ->with('error', 'Data buku tidak ditemukan.');
    }

    $data = $this->bookData();

    $file = $this->request->getFile('file_buku');

    if ($file && $file->isValid() && !$file->hasMoved()) {

        if ($file->getExtension() !== 'pdf') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'File buku harus berformat PDF.');
        }

        $namaFile = $file->getRandomName();

        $file->move(
            FCPATH . 'uploads/buku',
            $namaFile
        );

        if (!empty($buku['file_buku'])) {

            $fileLama = FCPATH . 'uploads/buku/' . $buku['file_buku'];

            if (file_exists($fileLama)) {
                unlink($fileLama);
            }
        }

        $data['file_buku'] = $namaFile;
    }

    $this->bukuModel->update($id, $data);

    return redirect()->to('/buku')
        ->with('success', 'Buku berhasil diperbarui.');
}

  public function delete(int $id)
{
    if ($redirect = $this->auth()) {
        return $redirect;
    }

    $buku = $this->bukuModel->find($id);

    if (!$buku) {
        return redirect()->to('/buku')
            ->with('error', 'Data buku tidak ditemukan.');
    }

    if (!empty($buku['file_buku'])) {

        $file = FCPATH . 'uploads/buku/' . $buku['file_buku'];

        if (file_exists($file)) {
            unlink($file);
        }
    }

    $this->bukuModel->delete($id);

    return redirect()->to('/buku')
        ->with('success', 'Buku berhasil dihapus.');
}

    private function rules(): array
    {
        return [
            'judul' => 'required|min_length[3]|max_length[200]',
            'penulis' => 'required|max_length[150]',
            'penerbit' => 'permit_empty|max_length[150]',
            'tahun_terbit' => 'permit_empty|numeric|exact_length[4]',
            'kategori' => 'permit_empty|max_length[100]',
            'jumlah_halaman' => 'permit_empty|numeric|greater_than_equal_to[1]',
            'deskripsi' => 'permit_empty',
        ];
    }

    private function bookData(): array
    {
        return [
            'judul' => trim((string) $this->request->getPost('judul')),
            'penulis' => trim((string) $this->request->getPost('penulis')),
            'penerbit' => trim((string) $this->request->getPost('penerbit')),
            'tahun_terbit' => $this->request->getPost('tahun_terbit') ?: null,
            'kategori' => trim((string) $this->request->getPost('kategori')),
            'jumlah_halaman' => $this->request->getPost('jumlah_halaman') ?: null,
            'deskripsi' => trim((string) $this->request->getPost('deskripsi')),
        ];
    }
}
