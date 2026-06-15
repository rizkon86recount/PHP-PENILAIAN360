<?php
require_role('HR');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['action'] ?? '') === 'delete') {
        execute_query('DELETE FROM assessment_periods WHERE id = ?', [(int) $_POST['id']]);
        flash('success', 'Periode dihapus.');
    } elseif (!empty($_POST['id'])) {
        execute_query('UPDATE assessment_periods SET name = ?, start_date = ?, end_date = ?, status = ? WHERE id = ?', [$_POST['name'], $_POST['start_date'], $_POST['end_date'], $_POST['status'], (int) $_POST['id']]);
        flash('success', 'Periode diperbarui.');
    } else {
        execute_query('INSERT INTO assessment_periods (name, start_date, end_date, status) VALUES (?, ?, ?, ?)', [$_POST['name'], $_POST['start_date'], $_POST['end_date'], $_POST['status']]);
        flash('success', 'Periode ditambahkan.');
    }
    redirect('index.php?page=hr/periods');
}
$edit = isset($_GET['edit']) ? fetch_one('SELECT * FROM assessment_periods WHERE id = ?', [(int) $_GET['edit']]) : null;
$rows = fetch_all('SELECT * FROM assessment_periods ORDER BY start_date DESC');
?>
<h1 class="h3 mb-3">CRUD Periode Penilaian</h1>
<div class="row g-3">
    <div class="col-lg-4"><div class="card border-0 shadow-sm"><div class="card-body">
        <h2 class="h5"><?= $edit ? 'Edit' : 'Tambah' ?> Periode</h2>
        <form method="post">
            <input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">
            <div class="mb-3"><label class="form-label">Nama</label><input name="name" class="form-control" value="<?= e($edit['name'] ?? '') ?>" required></div>
            <div class="mb-3"><label class="form-label">Mulai</label><input type="date" name="start_date" class="form-control" value="<?= e($edit['start_date'] ?? '') ?>" required></div>
            <div class="mb-3"><label class="form-label">Selesai</label><input type="date" name="end_date" class="form-control" value="<?= e($edit['end_date'] ?? '') ?>" required></div>
            <div class="mb-3"><label class="form-label">Status</label><select name="status" class="form-select"><option value="ACTIVE" <?= ($edit['status'] ?? '') === 'ACTIVE' ? 'selected' : '' ?>>ACTIVE</option><option value="CLOSED" <?= ($edit['status'] ?? '') === 'CLOSED' ? 'selected' : '' ?>>CLOSED</option></select></div>
            <button class="btn btn-primary">Simpan</button>
            <?php if ($edit): ?><a class="btn btn-light" href="<?= e(app_url('index.php?page=hr/periods')) ?>">Batal</a><?php endif; ?>
        </form>
    </div></div></div>
    <div class="col-lg-8"><div class="card border-0 shadow-sm"><div class="card-body table-responsive">
        <table class="table align-middle"><thead><tr><th>Nama</th><th>Mulai</th><th>Selesai</th><th>Status</th><th class="text-end">Aksi</th></tr></thead><tbody>
            <?php foreach ($rows as $row): ?><tr><td><?= e($row['name']) ?></td><td><?= e($row['start_date']) ?></td><td><?= e($row['end_date']) ?></td><td><span class="badge text-bg-<?= $row['status'] === 'ACTIVE' ? 'success' : 'secondary' ?>"><?= e($row['status']) ?></span></td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="<?= e(app_url('index.php?page=hr/periods&edit=' . $row['id'])) ?>">Edit</a> <form method="post" class="d-inline"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= e($row['id']) ?>"><button class="btn btn-sm btn-outline-danger" data-confirm="Hapus periode ini?">Hapus</button></form></td></tr><?php endforeach; ?>
        </tbody></table>
    </div></div></div>
</div>

