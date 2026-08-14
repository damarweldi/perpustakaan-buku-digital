    </main>

    <footer class="text-center py-3 mt-auto border-top bg-white">
        <div class="container">
            <small class="text-secondary">
                &copy; <?= date('Y') ?> Perpustakaan Buku Digital.
                All Rights Reserved.
                <br>
                Created by <strong>Damar Weldi Alzian</strong>
            </small>
        </div>
    </footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.querySelectorAll('.btn-delete').forEach(function(button) {
    button.addEventListener('click', function() {

        const form = this.closest('form');

        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: 'Data buku dan file PDF akan dihapus.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });

    });
});

<?php if (session()->getFlashdata('success')): ?>
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: '<?= session()->getFlashdata('success') ?>',
    showConfirmButton: false,
    timer: 2000
});
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
Swal.fire({
    icon: 'error',
    title: 'Gagal!',
    text: '<?= session()->getFlashdata('error') ?>'
});
<?php endif; ?>
</script>

</body>
</html>