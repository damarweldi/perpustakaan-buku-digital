<?= view('layouts/header', ['title' => $title]) ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">

    <div>
        <h2 class="fw-bold mb-1">Data Buku</h2>
        <p class="text-secondary mb-0">
            Kelola koleksi buku perpustakaan.
        </p>
    </div>

    <a href="<?= site_url('buku/create') ?>" class="btn btn-dark">
        <i class="bi bi-plus-lg me-1"></i>
        Tambah Buku
    </a>

</div>


<div class="card p-4">

    <!-- FORM PENCARIAN -->
    <form method="get" action="<?= site_url('buku') ?>" class="row g-2 mb-4">

        <div class="col-md-10">
            <input
                type="search"
                name="keyword"
                class="form-control"
                value="<?= esc($keyword) ?>"
                placeholder="Cari judul, penulis, penerbit, atau kategori..."
            >
        </div>

        <div class="col-md-2 d-grid">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-search me-1"></i>
                Cari
            </button>
        </div>

    </form>


    <!-- HASIL PENCARIAN -->
    <?php if ($keyword !== ''): ?>

        <div class="alert alert-info py-2">
            Hasil pencarian untuk:
            <strong><?= esc($keyword) ?></strong>

            <a href="<?= site_url('buku') ?>" class="float-end">
                Reset
            </a>
        </div>

    <?php endif; ?>


    <!-- TABEL DATA BUKU -->
    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">

                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Kategori</th>
                    <th>Halaman</th>
                    <th class="text-center">File</th>
                    <th class="text-center">Aksi</th>
                </tr>

            </thead>


            <tbody>

                <?php if ($buku): ?>

                    <?php $no = 1 + (($pager->getCurrentPage() - 1) * 5); ?>

                    <?php foreach ($buku as $item): ?>

                        <tr>

                            <!-- NOMOR -->
                            <td>
                                <?= $no++ ?>
                            </td>


                            <!-- JUDUL -->
                            <td class="fw-semibold">
                                <?= esc($item['judul']) ?>
                            </td>


                            <!-- PENULIS -->
                            <td>
                                <?= esc($item['penulis']) ?>
                            </td>


                            <!-- PENERBIT -->
                            <td>
                                <?= esc($item['penerbit'] ?: '-') ?>
                            </td>


                            <!-- TAHUN -->
                            <td>
                                <?= esc($item['tahun_terbit'] ?: '-') ?>
                            </td>


                            <!-- KATEGORI -->
                            <td>
                                <span class="badge text-bg-light">
                                    <?= esc($item['kategori'] ?: '-') ?>
                                </span>
                            </td>


                            <!-- JUMLAH HALAMAN -->
                            <td>
                                <?= esc($item['jumlah_halaman'] ?: '-') ?>
                            </td>


                            <!-- FILE PDF -->
                            <td class="text-center">

                                <?php if (!empty($item['file_buku'])): ?>

                                    <a
                                        href="<?= base_url('uploads/buku/' . $item['file_buku']) ?>"
                                        target="_blank"
                                        class="btn btn-sm btn-primary"
                                        title="Baca PDF"
                                    >
                                        <i class="bi bi-file-earmark-pdf"></i>
                                        Baca
                                    </a>

                                <?php else: ?>

                                    <span class="text-secondary">
                                        -
                                    </span>

                                <?php endif; ?>

                            </td>


                            <!-- AKSI -->
                            <td class="text-center text-nowrap">

                                <!-- TOMBOL EDIT -->
                                <a
                                    href="<?= site_url('buku/edit/' . $item['id']) ?>"
                                    class="btn btn-sm btn-warning"
                                    title="Edit Buku"
                                >
                                    <i class="bi bi-pencil-square"></i>
                                </a>


                                <!-- FORM HAPUS -->
                                <form
                                    action="<?= site_url('buku/delete/' . $item['id']) ?>"
                                    method="post"
                                    class="d-inline form-delete"
                                >

                                    <?= csrf_field() ?>

                                    <button
                                        type="button"
                                        class="btn btn-sm btn-danger btn-delete"
                                        title="Hapus Buku"
                                    >
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>


                <?php else: ?>

                    <tr>

                        <td colspan="9" class="text-center text-secondary py-5">
                            Belum ada data buku.
                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>


    <!-- PAGINATION -->
    <?php if ($pager->getPageCount() > 1): ?>

        <div class="mt-3">
            <?= $pager->links() ?>
        </div>

    <?php endif; ?>

</div>


<!-- SWEETALERT2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.querySelectorAll('.btn-delete').forEach(function(button) {

    button.addEventListener('click', function() {

        const form = this.closest('.form-delete');

        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: 'Data buku yang dihapus tidak dapat dikembalikan!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#dc3545'
        }).then((result) => {

            if (result.isConfirmed) {
                form.submit();
            }

        });

    });

});
</script>


<!-- NOTIFIKASI CREATE / UPDATE / DELETE -->
<?php if (session()->getFlashdata('success')): ?>

<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: '<?= esc(session()->getFlashdata('success')) ?>',
    timer: 2500,
    showConfirmButton: false
});
</script>

<?php endif; ?>


<!-- NOTIFIKASI ERROR -->
<?php if (session()->getFlashdata('error')): ?>

<script>
Swal.fire({
    icon: 'error',
    title: 'Gagal!',
    text: '<?= esc(session()->getFlashdata('error')) ?>'
});
</script>

<?php endif; ?>


<?= view('layouts/footer') ?>