<?php
require_role('HR');
$values = fetch_all('SELECT * FROM akhlak_values ORDER BY sort_order');
$canSaveQuestionnaire = count($values) > 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['action'] ?? '') === 'delete') {
        execute_query('DELETE FROM questionnaires WHERE id = ?', [(int) $_POST['id']]);
        flash('success', 'Kuesioner dihapus.');
    } elseif (!empty($_POST['id'])) {
        if (!$canSaveQuestionnaire) {
            flash('warning', 'Buat minimal satu Nilai AKHLAK terlebih dahulu.');
            redirect('index.php?page=hr/questionnaires');
        }
        execute_query('UPDATE questionnaires SET akhlak_value_id = ?, question_text = ?, is_active = ? WHERE id = ?', [(int) $_POST['akhlak_value_id'], $_POST['question_text'], (int) $_POST['is_active'], (int) $_POST['id']]);
        flash('success', 'Kuesioner diperbarui.');
    } else {
        if (!$canSaveQuestionnaire) {
            flash('warning', 'Buat minimal satu Nilai AKHLAK terlebih dahulu.');
            redirect('index.php?page=hr/questionnaires');
        }
        execute_query('INSERT INTO questionnaires (akhlak_value_id, question_text, is_active) VALUES (?, ?, ?)', [(int) $_POST['akhlak_value_id'], $_POST['question_text'], (int) $_POST['is_active']]);
        flash('success', 'Kuesioner ditambahkan.');
    }
    redirect('index.php?page=hr/questionnaires');
}
$edit = isset($_GET['edit']) ? fetch_one('SELECT * FROM questionnaires WHERE id = ?', [(int) $_GET['edit']]) : null;
$rows = fetch_all('SELECT q.*, a.name AS value_name FROM questionnaires q JOIN akhlak_values a ON a.id = q.akhlak_value_id ORDER BY a.sort_order, q.id');
?>
<h1 class="h3 mb-3">CRUD Kuesioner</h1>
<div class="row g-3">
    <div class="col-lg-4"><div class="card border-0 shadow-sm"><div class="card-body">
        <h2 class="h5"><?= $edit ? 'Edit' : 'Tambah' ?> Pertanyaan</h2>
        <?php if (!$canSaveQuestionnaire): ?>
            <div class="alert alert-warning small">
                Isi data Nilai AKHLAK dulu supaya dropdown kuesioner tersedia.
                <div class="mt-2">
                    <a class="btn btn-sm btn-outline-primary" href="<?= e(app_url('index.php?page=hr/akhlak_values')) ?>">Tambah Nilai AKHLAK</a>
                </div>
            </div>
        <?php endif; ?>
        <form method="post">
            <input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">
            <div class="mb-3"><label class="form-label">Nilai AKHLAK</label><select name="akhlak_value_id" class="form-select" required <?= empty($values) ? 'disabled' : '' ?>><?php if (empty($values)): ?><option value="">Belum ada nilai AKHLAK</option><?php else: ?><option value="">Pilih nilai AKHLAK</option><?php foreach ($values as $v): ?><option value="<?= e($v['id']) ?>" <?= ($edit['akhlak_value_id'] ?? '') == $v['id'] ? 'selected' : '' ?>><?= e($v['name']) ?></option><?php endforeach; ?><?php endif; ?></select></div>
            <div class="mb-3"><label class="form-label">Pertanyaan</label><textarea name="question_text" class="form-control" rows="4" required><?= e($edit['question_text'] ?? '') ?></textarea></div>
            <div class="mb-3"><label class="form-label">Status</label><select name="is_active" class="form-select"><option value="1" <?= ($edit['is_active'] ?? 1) == 1 ? 'selected' : '' ?>>Aktif</option><option value="0" <?= ($edit['is_active'] ?? 1) == 0 ? 'selected' : '' ?>>Nonaktif</option></select></div>
            <button class="btn btn-primary" <?= !$canSaveQuestionnaire ? 'disabled' : '' ?>>Simpan</button>
            <?php if ($edit): ?><a class="btn btn-light" href="<?= e(app_url('index.php?page=hr/questionnaires')) ?>">Batal</a><?php endif; ?>
        </form>
    </div></div></div>
    <div class="col-lg-8"><div class="card border-0 shadow-sm"><div class="card-body table-responsive">
        <table class="table align-middle"><thead><tr><th>Nilai</th><th>Pertanyaan</th><th>Status</th><th class="text-end">Aksi</th></tr></thead><tbody>
            <?php foreach ($rows as $row): ?><tr><td><?= e($row['value_name']) ?></td><td><?= e($row['question_text']) ?></td><td><?= $row['is_active'] ? '<span class="badge text-bg-success">Aktif</span>' : '<span class="badge text-bg-secondary">Nonaktif</span>' ?></td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="<?= e(app_url('index.php?page=hr/questionnaires&edit=' . $row['id'])) ?>">Edit</a> <form method="post" class="d-inline"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= e($row['id']) ?>"><button class="btn btn-sm btn-outline-danger" data-confirm="Hapus pertanyaan ini?">Hapus</button></form></td></tr><?php endforeach; ?>
        </tbody></table>
    </div></div></div>
</div>
