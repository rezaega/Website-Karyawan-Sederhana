<?= view('layout/header') ?>
<?= view('layout/sidebar') ?>

<h4 class="mb-4">Dashboard</h4>

<!-- Total Karyawan -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h6>Total Karyawan</h6>
                <h2><?= $totalKaryawan ?></h2>
            </div>
        </div>
    </div>
</div>

<!-- Jumlah per Jabatan -->
<h5>Jumlah Karyawan per Jabatan</h5>
<div class="row mb-4">
    <?php foreach ($jabatan as $j): ?>
        <div class="col-md-3 mb-2">
            <div class="card">
                <div class="card-body">
                    <strong><?= $j['jabatan'] ?></strong>
                    <h4><?= $j['total'] ?></h4>
                </div>
            </div>
        </div>
    <?php endforeach ?>
</div>

<!-- Jumlah per Divisi -->
<h5>Jumlah Karyawan per Divisi</h5>
<div class="row">
    <?php foreach ($divisi as $d): ?>
        <div class="col-md-3 mb-2">
            <div class="card">
                <div class="card-body">
                    <strong><?= $d['divisi'] ?></strong>
                    <h4><?= $d['total'] ?></h4>
                </div>
            </div>
        </div>
    <?php endforeach ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<?= view('layout/footer') ?>
