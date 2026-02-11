<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>
<div class="d-flex" style="justify-content: space-between; align-items: center;">
    <a href="/karyawan/create" class="btn btn-primary mb-3">Tambah</a>
    <form action="/karyawan/dataKaryawan" method="get" class="mb-3">
        <div class="input-group">
            <input
                type="text"
                name="keyword"
                class="form-control"
                placeholder="Cari nama / jabatan / divisi..."
                value="<?= esc($keyword ?? '') ?>">
            <button class="btn btn-primary">Search</button>
        </div>
    </form>

</div>
<?php
$pager->setPath('/karyawan/dataKaryawan');
?>
<table class="table table-bordered">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Jabatan</th>
        <th>Divisi</th>
        <th>Email</th>
        <th>Aksi</th>
    </tr>
    <tbody>
        <?php if (empty($karyawan)): ?>
            <tr>
                <td colspan="4" class="text-center">Data tidak ditemukan</td>
            </tr>
        <?php endif ?>

        <?php
        $no = 1 + (5 * ($pager->getCurrentPage() - 1));
        foreach ($karyawan as $k):
        ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= esc($k['nama']) ?></td>
                <td><?= esc($k['jabatan']) ?></td>
                <td><?= esc($k['divisi']) ?></td>
                <td><?= esc($k['email']) ?></td>
                <td>
                    <a href="/karyawan/edit/<?= $k['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="#"
                        class="btn btn-danger btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#modalHapus"
                        data-id="<?= $k['id'] ?>">
                        Hapus
                    </a>
                </td>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>
<div class="d-flex justify-content-center">
    <?= $pager->links('default', 'bootstrap') ?>
</div>

<div class="modal fade" id="modalHapus" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <p>Apakah anda yakin ingin menghapus data ini?</p>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Tidak
                </button>
                <a href="#" id="btnHapus" class="btn btn-danger">
                    Ya, Hapus
                </a>
            </div>

        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modalHapus = document.getElementById('modalHapus');

        modalHapus.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget; // tombol Hapus
            const id = button.getAttribute('data-id'); // ambil id

            const btnHapus = document.getElementById('btnHapus');
            btnHapus.href = '/karyawan/delete/' + id;
        });
    });
</script>

<?= view('layout/footer') ?>