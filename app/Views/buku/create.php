<?= view('layouts/header', ['title' => $title]) ?>

<div class="mb-4">
    <h2 class="fw-bold mb-1">Tambah Buku</h2>
    <p class="text-secondary mb-0">Masukkan informasi buku baru.</p>
</div>

<div class="card p-4">
<form action="<?= site_url('buku/store') ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <?= view('buku/form') ?>
    <div class="d-flex gap-2">
        <button class="btn btn-dark"><i class="bi bi-save me-1"></i>Simpan</button>
        <a href="<?= site_url('buku') ?>" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
</div>

<?= view('layouts/footer') ?>
