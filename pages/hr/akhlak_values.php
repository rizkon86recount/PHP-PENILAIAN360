<?php
require_role('HR');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['action'] ?? '') === 'delete') {
        execute_query('DELETE FROM akhlak_values WHERE id = ?', [(int) $_POST['id']]);
        flash('success', 'Nilai AKHLAK dihapus.');
    } elseif (!empty($_POST['id'])) {
        execute_query('UPDATE akhlak_values SET name = ?, description = ?, sort_order = ? WHERE id = ?', [$_POST['name'], $_POST['description'], (int) $_POST['sort_order'], (int) $_POST['id']]);
        flash('success', 'Nilai AKHLAK diperbarui.');
    } else {
        execute_query('INSERT INTO akhlak_values (name, description, sort_order) VALUES (?, ?, ?)', [$_POST['name'], $_POST['description'], (int) $_POST['sort_order']]);
        flash('success', 'Nilai AKHLAK ditambahkan.');
    }
    redirect('index.php?page=hr/akhlak_values');
}
$edit = isset($_GET['edit']) ? fetch_one('SELECT * FROM akhlak_values WHERE id = ?', [(int) $_GET['edit']]) : null;
$rows = fetch_all('SELECT * FROM akhlak_values ORDER BY sort_order, name');
?>
<h1 class="h3 mb-3">CRUD Nilai AKHLAK</h1>
<div class="row g-3">
    <div class="col-lg-4"><div class="card border-0 shadow-sm"><div class="card-body">
        <h2 class="h5"><?= $edit ? 'Edit' : 'Tambah' ?> Nilai</h2>
        <form method="post">
            <input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">
            <div class="mb-3"><label class="form-label">Nama</label><input name="name" class="form-control" value="<?= e($edit['name'] ?? '') ?>" required></div>
            <div class="mb-3"><label class="form-label">Urutan</label><input type="number" name="sort_order" class="form-control" value="<?= e($edit['sort_order'] ?? '1') ?>" required></div>
            <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control"><?= e($edit['description'] ?? '') ?></textarea></div>
            <button class="btn btn-primary">Simpan</button>
            <?php if ($edit): ?><a class="btn btn-light" href="<?= e(app_url('index.php?page=hr/akhlak_values')) ?>">Batal</a><?php endif; ?>
        </form>
    </div></div></div>
    <div class="col-lg-8"><div class="card border-0 shadow-sm"><div class="card-body table-responsive">
        <table class="table align-middle"><thead><tr><th>Urutan</th><th>Nama</th><th>Deskripsi</th><th class="text-end">Aksi</th></tr></thead><tbody>
            <?php foreach ($rows as $row): ?><tr>
                <td><?= e($row['sort_order']) ?></td><td><?= e($row['name']) ?></td><td><?= e($row['description']) ?></td>
                <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="<?= e(app_url('index.php?page=hr/akhlak_values&edit=' . $row['id'])) ?>">Edit</a>
                    <form method="post" class="d-inline"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= e($row['id']) ?>"><button class="btn btn-sm btn-outline-danger" data-confirm="Hapus nilai ini?">Hapus</button></form></td>
            </tr><?php endforeach; ?>
        </tbody></table>
    </div></div></div>
</div>

