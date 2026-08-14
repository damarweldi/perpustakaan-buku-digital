<?= view('layouts/header', ['title' => $title]) ?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold mb-1">
            Dashboard
        </h2>

        <p class="text-secondary mb-0">
            Selamat datang, <?= esc(session()->get('nama')) ?> 👋
        </p>
    </div>

    <a href="<?= site_url('buku/create') ?>" class="btn btn-dark">
        <i class="bi bi-plus-lg me-1"></i>
        Tambah Buku
    </a>

</div>


<!-- STATISTIK -->
<div class="row g-4 mb-4">

    <!-- TOTAL BUKU -->
    <div class="col-md-6 col-lg-3">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <p class="text-secondary mb-1">
                            Total Buku
                        </p>

                        <h2 class="fw-bold mb-0">
                            <?= $totalBuku ?>
                        </h2>

                    </div>

                    <div class="fs-1 text-primary">
                        <i class="bi bi-book"></i>
                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- BUKU PDF -->
    <div class="col-md-6 col-lg-3">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <p class="text-secondary mb-1">
                            Buku Digital
                        </p>

                        <h2 class="fw-bold mb-0">
                            <?= $bukuDenganPdf ?>
                        </h2>

                    </div>

                    <div class="fs-1 text-danger">
                        <i class="bi bi-file-earmark-pdf"></i>
                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- KATEGORI -->
    <div class="col-md-6 col-lg-3">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <p class="text-secondary mb-1">
                            Total Kategori
                        </p>

                        <h2 class="fw-bold mb-0">
                            <?= $totalKategori ?>
                        </h2>

                    </div>

                    <div class="fs-1 text-success">
                        <i class="bi bi-tags"></i>
                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- PENULIS -->
    <div class="col-md-6 col-lg-3">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <p class="text-secondary mb-1">
                            Total Penulis
                        </p>

                        <h2 class="fw-bold mb-0">
                            <?= $totalPenulis ?>
                        </h2>

                    </div>

                    <div class="fs-1 text-warning">
                        <i class="bi bi-person-lines-fill"></i>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- BUKU TERBARU -->
<div class="card border-0 shadow-sm">

    <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h4 class="fw-bold mb-1">
                    Buku Terbaru
                </h4>

                <p class="text-secondary mb-0">
                    5 buku terakhir yang ditambahkan.
                </p>

            </div>

            <a href="<?= site_url('buku') ?>" class="btn btn-outline-dark btn-sm">
                Lihat Semua
            </a>

        </div>


        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>
                        <th>No</th>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Kategori</th>
                        <th class="text-center">File</th>
                    </tr>

                </thead>

                <tbody>

                    <?php if (!empty($bukuTerbaru)): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($bukuTerbaru as $item): ?>

                            <tr>

                                <td>
                                    <?= $no++ ?>
                                </td>

                                <td class="fw-semibold">
                                    <?= esc($item['judul']) ?>
                                </td>

                                <td>
                                    <?= esc($item['penulis']) ?>
                                </td>

                                <td>

                                    <span class="badge text-bg-light">

                                        <?= esc(
                                            !empty($item['kategori'])
                                                ? $item['kategori']
                                                : '-'
                                        ) ?>

                                    </span>

                                </td>

                                <td class="text-center">

                                    <?php if (!empty($item['file_buku'])): ?>

                                        <a
                                            href="<?= base_url('uploads/buku/' . $item['file_buku']) ?>"
                                            target="_blank"
                                            class="btn btn-sm btn-primary"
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

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="5" class="text-center text-secondary py-4">

                                Belum ada data buku.

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>


<?= view('layouts/footer') ?>