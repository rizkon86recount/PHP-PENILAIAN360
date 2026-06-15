<?php
require_role('HR');
$periods = fetch_all('SELECT * FROM assessment_periods ORDER BY start_date DESC');
$employees = employee_options();
$types = ['ATASAN', 'PEER', 'BAWAHAN', 'SELF'];
$canSaveAssignment = count($periods) > 0 && count($employees) > 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['action'] ?? '') === 'delete') {
        execute_query('DELETE FROM rater_assignments WHERE id = ? AND status != "SUBMITTED"', [(int) $_POST['id']]);
        flash('success', 'Mapping penilai dihapus jika belum submitted.');
    } elseif (!empty($_POST['id'])) {
        if (!$canSaveAssignment) {
            flash('warning', 'Buat minimal satu Periode dan satu Karyawan aktif terlebih dahulu.');
            redirect('index.php?page=hr/rater_assignments');
        }
        execute_query('
            UPDATE rater_assignments
            SET period_id = ?, employee_id = ?, rater_employee_id = ?, rater_type = ?, due_date = ?
            WHERE id = ? AND status != "SUBMITTED"
        ', [(int) $_POST['period_id'], (int) $_POST['employee_id'], (int) $_POST['rater_employee_id'], $_POST['rater_type'], $_POST['due_date'], (int) $_POST['id']]);
        flash('success', 'Mapping penilai diperbarui jika belum submitted.');
    } else {
        if (!$canSaveAssignment) {
            flash('warning', 'Buat minimal satu Periode dan satu Karyawan aktif terlebih dahulu.');
            redirect('index.php?page=hr/rater_assignments');
        }
        execute_query('
            INSERT INTO rater_assignments (period_id, employee_id, rater_employee_id, rater_type, due_date, status)
            VALUES (?, ?, ?, ?, ?, "PENDING")
        ', [(int) $_POST['period_id'], (int) $_POST['employee_id'], (int) $_POST['rater_employee_id'], $_POST['rater_type'], $_POST['due_date']]);
        flash('success', 'Mapping penilai ditambahkan.');
    }
    redirect('index.php?page=hr/rater_assignments');
}

$edit = isset($_GET['edit']) ? fetch_one('SELECT * FROM rater_assignments WHERE id = ?', [(int) $_GET['edit']]) : null;
$rows = fetch_all('
    SELECT ra.*, ap.name AS period_name, e.name AS employee_name, r.name AS rater_name
    FROM rater_assignments ra
    JOIN assessment_periods ap ON ap.id = ra.period_id
    JOIN employees e ON e.id = ra.employee_id
    JOIN employees r ON r.id = ra.rater_employee_id
    ORDER BY ap.start_date DESC, e.name, ra.rater_type
');
?>
<h1 class="h3 mb-3">CRUD Mapping Penilai</h1>
<div class="row g-3">
    <div class="col-xl-4"><div class="card border-0 shadow-sm"><div class="card-body">
        <h2 class="h5"><?= $edit ? 'Edit' : 'Tambah' ?> Assignment</h2>
        <?php if (!$canSaveAssignment): ?>
            <div class="alert alert-warning small">
                Isi data Periode dan Karyawan aktif dulu supaya dropdown mapping penilai tersedia.
                <div class="mt-2 d-flex gap-2 flex-wrap">
                    <a class="btn btn-sm btn-outline-primary" href="<?= e(app_url('index.php?page=hr/periods')) ?>">Tambah Periode</a>
                    <a class="btn btn-sm btn-outline-primary" href="<?= e(app_url('index.php?page=hr/employees')) ?>">Tambah Karyawan</a>
                </div>
            </div>
        <?php endif; ?>
        <form method="post">
            <input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">
            <div class="mb-3"><label class="form-label">Periode</label><select name="period_id" class="form-select" required <?= empty($periods) ? 'disabled' : '' ?>><?php if (empty($periods)): ?><option value="">Belum ada periode</option><?php else: ?><option value="">Pilih periode</option><?php foreach ($periods as $p): ?><option value="<?= e($p['id']) ?>" <?= ($edit['period_id'] ?? '') == $p['id'] ? 'selected' : '' ?>><?= e($p['name']) ?></option><?php endforeach; ?><?php endif; ?></select></div>
            <div class="mb-3"><label class="form-label">Karyawan Dinilai</label><select name="employee_id" class="form-select" required <?= empty($employees) ? 'disabled' : '' ?>><?php if (empty($employees)): ?><option value="">Belum ada karyawan aktif</option><?php else: ?><option value="">Pilih karyawan</option><?php foreach ($employees as $employee): ?><option value="<?= e($employee['id']) ?>" <?= ($edit['employee_id'] ?? '') == $employee['id'] ? 'selected' : '' ?>><?= e($employee['name']) ?></option><?php endforeach; ?><?php endif; ?></select></div>
            <div class="mb-3"><label class="form-label">Penilai</label><select name="rater_employee_id" class="form-select" required <?= empty($employees) ? 'disabled' : '' ?>><?php if (empty($employees)): ?><option value="">Belum ada karyawan aktif</option><?php else: ?><option value="">Pilih penilai</option><?php foreach ($employees as $employee): ?><option value="<?= e($employee['id']) ?>" <?= ($edit['rater_employee_id'] ?? '') == $employee['id'] ? 'selected' : '' ?>><?= e($employee['name']) ?></option><?php endforeach; ?><?php endif; ?></select></div>
            <div class="mb-3"><label class="form-label">Jenis Penilai</label><select name="rater_type" class="form-select"><?php foreach ($types as $type): ?><option value="<?= e($type) ?>" <?= ($edit['rater_type'] ?? '') === $type ? 'selected' : '' ?>><?= e($type) ?></option><?php endforeach; ?></select></div>
            <div class="mb-3"><label class="form-label">Batas Waktu</label><input type="date" name="due_date" class="form-control" value="<?= e($edit['due_date'] ?? date('Y-m-d', strtotime('+14 days'))) ?>"></div>
            <button class="btn btn-primary" <?= !$canSaveAssignment ? 'disabled' : '' ?>>Simpan</button>
            <?php if ($edit): ?><a class="btn btn-light" href="<?= e(app_url('index.php?page=hr/rater_assignments')) ?>">Batal</a><?php endif; ?>
        </form>
    </div></div></div>
    <div class="col-xl-8"><div class="card border-0 shadow-sm"><div class="card-body table-responsive">
        <table class="table align-middle"><thead><tr><th>Periode</th><th>Dinilai</th><th>Penilai</th><th>Jenis</th><th>Due</th><th>Status</th><th class="text-end">Aksi</th></tr></thead><tbody>
        <?php foreach ($rows as $row): ?><tr>
            <td><?= e($row['period_name']) ?></td><td><?= e($row['employee_name']) ?></td><td><?= e($row['rater_name']) ?></td><td><?= e($row['rater_type']) ?></td><td><?= e($row['due_date']) ?></td><td><span class="badge text-bg-<?= $row['status'] === 'SUBMITTED' ? 'success' : ($row['status'] === 'DRAFT' ? 'warning' : 'secondary') ?>"><?= e($row['status']) ?></span></td>
            <td class="text-end"><a class="btn btn-sm btn-outline-primary <?= $row['status'] === 'SUBMITTED' ? 'disabled' : '' ?>" href="<?= e(app_url('index.php?page=hr/rater_assignments&edit=' . $row['id'])) ?>">Edit</a>
                <form method="post" class="d-inline"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= e($row['id']) ?>"><button class="btn btn-sm btn-outline-danger" data-confirm="Hapus mapping ini?" <?= $row['status'] === 'SUBMITTED' ? 'disabled' : '' ?>>Hapus</button></form></td>
        </tr><?php endforeach; ?>
        </tbody></table>
    </div></div></div>
</div>
