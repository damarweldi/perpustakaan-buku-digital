<?php $buku = $buku ?? []; ?>

<div class="row g-3">

    <div class="col-md-8">
        <label class="form-label">
            Judul Buku <span class="text-danger">*</span>
        </label>

        <input
            type="text"
            name="judul"
            class="form-control"
            value="<?= old('judul', $buku['judul'] ?? '') ?>"
            required
        >
    </div>

    <div class="col-md-4">
        <label class="form-label">Kategori</label>

        <input
            type="text"
            name="kategori"
            class="form-control"
            value="<?= old('kategori', $buku['kategori'] ?? '') ?>"
            placeholder="Contoh: Teknologi"
        >
    </div>

    <div class="col-md-6">
        <label class="form-label">
            Penulis <span class="text-danger">*</span>
        </label>

        <input
            type="text"
            name="penulis"
            class="form-control"
            value="<?= old('penulis', $buku['penulis'] ?? '') ?>"
            required
        >
    </div>

    <div class="col-md-6">
        <label class="form-label">Penerbit</label>

        <input
            type="text"
            name="penerbit"
            class="form-control"
            value="<?= old('penerbit', $buku['penerbit'] ?? '') ?>"
        >
    </div>

    <div class="col-md-6">
        <label class="form-label">Tahun Terbit</label>

        <input
            type="number"
            name="tahun_terbit"
            class="form-control"
            min="1000"
            max="9999"
            value="<?= old('tahun_terbit', $buku['tahun_terbit'] ?? '') ?>"
        >
    </div>

    <div class="col-md-6">
        <label class="form-label">Jumlah Halaman</label>

        <input
            type="number"
            name="jumlah_halaman"
            class="form-control"
            min="1"
            value="<?= old('jumlah_halaman', $buku['jumlah_halaman'] ?? '') ?>"
        >
    </div>

    <div class="col-12">
        <label class="form-label">Deskripsi</label>

        <textarea
            name="deskripsi"
            class="form-control"
            rows="5"
            placeholder="Deskripsi singkat buku..."
        ><?= old('deskripsi', $buku['deskripsi'] ?? '') ?></textarea>
    </div>

    <div class="col-12">
        <label class="form-label">File Buku (PDF)</label>

        <?php if (!empty($buku['file_buku'])): ?>
            <div class="mb-2">
                <small class="text-success">
                    File saat ini:
                    <?= esc($buku['file_buku']) ?>
                </small>
            </div>
        <?php endif; ?>

        <input
            type="file"
            name="file_buku"
            class="form-control"
            accept=".pdf,application/pdf"
        >

        <div class="form-text">
            Format file yang diperbolehkan: PDF.
        </div>
    </div>

</div>

<hr class="my-4">