<?php
require_role('HR');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['action'] ?? '') === 'delete') {
        execute_query('DELETE FROM divisions WHERE id = ?', [(int) $_POST['id']]);
        flash('success', 'Divisi dihapus.');
    } elseif (!empty($_POST['id'])) {
        execute_query('UPDATE divisions SET name = ?, description = ? WHERE id = ?', [$_POST['name'], $_POST['description'], (int) $_POST['id']]);
        flash('success', 'Divisi diperbarui.');
    } else {
        execute_query('INSERT INTO divisions (name, description) VALUES (?, ?)', [$_POST['name'], $_POST['description']]);
        flash('success', 'Divisi ditambahkan.');
    }
    redirect('index.php?page=hr/divisions');
}
$edit = isset($_GET['edit']) ? fetch_one('SELECT * FROM divisions WHERE id = ?', [(int) $_GET['edit']]) : null;
$rows = fetch_all('SELECT * FROM divisions ORDER BY name');
?>
<h1 class="h3 mb-3">CRUD Divisi</h1>
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm"><div class="card-body">
            <h2 class="h5"><?= $edit ? 'Edit' : 'Tambah' ?> Divisi</h2>
            <form method="post">
                <input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">
                <div class="mb-3"><label class="form-label">Nama</label><input name="name" class="form-control" value="<?= e($edit['name'] ?? '') ?>" required></div>
                <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control"><?= e($edit['description'] ?? '') ?></textarea></div>
                <button class="btn btn-primary">Simpan</button>
                <?php if ($edit): ?><a class="btn btn-light" href="<?= e(app_url('index.php?page=hr/divisions')) ?>">Batal</a><?php endif; ?>
            </form>
        </div></div>
    </div>
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm"><div class="card-body table-responsive">
            <table class="table align-middle"><thead><tr><th>Nama</th><th>Deskripsi</th><th class="text-end">Aksi</th></tr></thead><tbody>
                <?php foreach ($rows as $row): ?><tr>
                    <td><?= e($row['name']) ?></td><td><?= e($row['description']) ?></td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-primary" href="<?= e(app_url('index.php?page=hr/divisions&edit=' . $row['id'])) ?>">Edit</a>
                        <form method="post" class="d-inline"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= e($row['id']) ?>"><button class="btn btn-sm btn-outline-danger" data-confirm="Hapus divisi ini?">Hapus</button></form>
                    </td>
                </tr><?php endforeach; ?>
            </tbody></table>
        </div></div>
    </div>
</div>

