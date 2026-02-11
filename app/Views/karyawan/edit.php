<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>
<div>
    <h5 class="fw-bold m-4" style="margin-bottom: 5">Edit Karyawan</h5>
<form action="/karyawan/update/<?= $karyawan['id'] ?>" method="post">
    <input name="nama" class="form-control mb-2" value="<?= $karyawan['nama'] ?>" required>

    <select name="jabatan" class="form-control mb-2" value="<?= $karyawan['jabatan'] ?>" required>
        <option value="">-- Pilih Jabatan --</option>
        <option value="Admin">Admin</option>
        <option value="HRD">HRD</option>
        <option value="Staff">Staff</option>
        <option value="Manager">Manager</option>
    </select>
    <select name="divisi" class="form-control mb-2" value="<?= $karyawan['divisi'] ?>" required>
        <option value="">-- Pilih Divisi --</option>
        <option value="Marketing">Marketing</option>
        <option value="Penjualan">Penjualan</option>
        <option value="Produksi">Produksi</option>
        <option value="Customer Service">Customer Service</option>
    </select>

    <input type="email" name="email" class="form-control mb-2" value="<?= $karyawan['email'] ?>" required>
    <button class="btn btn-primary">Update</button>
</form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    

<?= view('layout/footer') ?>
