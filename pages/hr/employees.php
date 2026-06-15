<?php
require_role('HR');
$divisions = fetch_all('SELECT * FROM divisions ORDER BY name');
$positions = fetch_all('SELECT * FROM positions ORDER BY level, name');
$supervisors = fetch_all('SELECT id, name FROM employees WHERE status = "ACTIVE" ORDER BY name');
$canSaveEmployee = count($divisions) > 0 && count($positions) > 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['action'] ?? '') === 'delete') {
        execute_query('UPDATE employees SET status = "INACTIVE" WHERE id = ?', [(int) $_POST['id']]);
        flash('success', 'Karyawan dinonaktifkan.');
    } else {
        if (!$canSaveEmployee) {
            flash('warning', 'Buat minimal satu Divisi dan satu Jabatan terlebih dahulu.');
            redirect('index.php?page=hr/employees');
        }
        $supervisorId = $_POST['supervisor_id'] !== '' ? (int) $_POST['supervisor_id'] : null;
        if (!empty($_POST['id'])) {
            execute_query('
                UPDATE employees
                SET employee_number = ?, name = ?, email = ?, division_id = ?, position_id = ?, supervisor_id = ?, hire_date = ?, status = ?
                WHERE id = ?
            ', [$_POST['employee_number'], $_POST['name'], $_POST['email'], (int) $_POST['division_id'], (int) $_POST['position_id'], $supervisorId, $_POST['hire_date'], $_POST['status'], (int) $_POST['id']]);
            $employee = fetch_one('SELECT user_id FROM employees WHERE id = ?', [(int) $_POST['id']]);
            if ($employee && $employee['user_id']) {
                execute_query('UPDATE users SET name = ?, email = ?, status = ? WHERE id = ?', [$_POST['name'], $_POST['email'], $_POST['status'], (int) $employee['user_id']]);
            }
            flash('success', 'Data karyawan diperbarui.');
        } else {
            execute_query('
                INSERT INTO employees (employee_number, name, email, division_id, position_id, supervisor_id, hire_date, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ', [$_POST['employee_number'], $_POST['name'], $_POST['email'], (int) $_POST['division_id'], (int) $_POST['position_id'], $supervisorId, $_POST['hire_date'], $_POST['status']]);
            $employeeId = (int) $pdo->lastInsertId();
            $password = password_hash($_POST['password'] ?: 'password', PASSWORD_DEFAULT);
            execute_query('INSERT INTO users (employee_id, name, email, password, role, status) VALUES (?, ?, ?, ?, "KARYAWAN", ?)', [$employeeId, $_POST['name'], $_POST['email'], $password, $_POST['status']]);
            $userId = (int) $pdo->lastInsertId();
            execute_query('UPDATE employees SET user_id = ? WHERE id = ?', [$userId, $employeeId]);
            flash('success', 'Karyawan dan akun login dibuat.');
        }
    }
    redirect('index.php?page=hr/employees');
}

$edit = isset($_GET['edit']) ? fetch_one('SELECT * FROM employees WHERE id = ?', [(int) $_GET['edit']]) : null;
$rows = fetch_all('
    SELECT e.*, d.name AS division_name, p.name AS position_name, s.name AS supervisor_name
    FROM employees e
    LEFT JOIN divisions d ON d.id = e.division_id
    LEFT JOIN positions p ON p.id = e.position_id
    LEFT JOIN employees s ON s.id = e.supervisor_id
    ORDER BY e.name
');
?>
<h1 class="h3 mb-3">CRUD Karyawan</h1>
<div class="row g-3">
    <div class="col-xl-4"><div class="card border-0 shadow-sm"><div class="card-body">
        <h2 class="h5"><?= $edit ? 'Edit' : 'Tambah' ?> Karyawan</h2>
        <?php if (!$canSaveEmployee): ?>
            <div class="alert alert-warning small">
                Isi data Divisi dan Jabatan dulu supaya pilihan dropdown karyawan tersedia.
                <div class="mt-2 d-flex gap-2 flex-wrap">
                    <a class="btn btn-sm btn-outline-primary" href="<?= e(app_url('index.php?page=hr/divisions')) ?>">Tambah Divisi</a>
                    <a class="btn btn-sm btn-outline-primary" href="<?= e(app_url('index.php?page=hr/positions')) ?>">Tambah Jabatan</a>
                </div>
            </div>
        <?php endif; ?>
        <form method="post">
            <input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">
            <div class="mb-2"><label class="form-label">NIK</label><input name="employee_number" class="form-control" value="<?= e($edit['employee_number'] ?? '') ?>" required></div>
            <div class="mb-2"><label class="form-label">Nama</label><input name="name" class="form-control" value="<?= e($edit['name'] ?? '') ?>" required></div>
            <div class="mb-2"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= e($edit['email'] ?? '') ?>" required></div>
            <?php if (!$edit): ?><div class="mb-2"><label class="form-label">Password Awal</label><input name="password" class="form-control" placeholder="Default: password"></div><?php endif; ?>
            <div class="mb-2"><label class="form-label">Divisi</label><select name="division_id" class="form-select" required <?= empty($divisions) ? 'disabled' : '' ?>><?php if (empty($divisions)): ?><option value="">Belum ada divisi</option><?php else: ?><option value="">Pilih divisi</option><?php foreach ($divisions as $d): ?><option value="<?= e($d['id']) ?>" <?= ($edit['division_id'] ?? '') == $d['id'] ? 'selected' : '' ?>><?= e($d['name']) ?></option><?php endforeach; ?><?php endif; ?></select></div>
            <div class="mb-2"><label class="form-label">Jabatan</label><select name="position_id" class="form-select" required <?= empty($positions) ? 'disabled' : '' ?>><?php if (empty($positions)): ?><option value="">Belum ada jabatan</option><?php else: ?><option value="">Pilih jabatan</option><?php foreach ($positions as $p): ?><option value="<?= e($p['id']) ?>" <?= ($edit['position_id'] ?? '') == $p['id'] ? 'selected' : '' ?>><?= e($p['name']) ?></option><?php endforeach; ?><?php endif; ?></select></div>
            <div class="mb-2"><label class="form-label">Atasan Langsung</label><select name="supervisor_id" class="form-select"><option value="">-</option><?php foreach ($supervisors as $s): ?><option value="<?= e($s['id']) ?>" <?= ($edit['supervisor_id'] ?? '') == $s['id'] ? 'selected' : '' ?>><?= e($s['name']) ?></option><?php endforeach; ?></select></div>
            <div class="mb-2"><label class="form-label">Tanggal Masuk</label><input type="date" name="hire_date" class="form-control" value="<?= e($edit['hire_date'] ?? date('Y-m-d')) ?>"></div>
            <div class="mb-3"><label class="form-label">Status</label><select name="status" class="form-select"><option value="ACTIVE" <?= ($edit['status'] ?? '') === 'ACTIVE' ? 'selected' : '' ?>>ACTIVE</option><option value="INACTIVE" <?= ($edit['status'] ?? '') === 'INACTIVE' ? 'selected' : '' ?>>INACTIVE</option></select></div>
            <button class="btn btn-primary" <?= !$canSaveEmployee ? 'disabled' : '' ?>>Simpan</button>
            <?php if ($edit): ?><a class="btn btn-light" href="<?= e(app_url('index.php?page=hr/employees')) ?>">Batal</a><?php endif; ?>
        </form>
    </div></div></div>
    <div class="col-xl-8"><div class="card border-0 shadow-sm"><div class="card-body table-responsive">
        <table class="table align-middle"><thead><tr><th>NIK</th><th>Nama</th><th>Divisi</th><th>Jabatan</th><th>Atasan</th><th>Status</th><th class="text-end">Aksi</th></tr></thead><tbody>
        <?php foreach ($rows as $row): ?><tr>
            <td><?= e($row['employee_number']) ?></td><td><?= e($row['name']) ?><div class="small text-muted"><?= e($row['email']) ?></div></td><td><?= e($row['division_name']) ?></td><td><?= e($row['position_name']) ?></td><td><?= e($row['supervisor_name']) ?></td><td><span class="badge text-bg-<?= $row['status'] === 'ACTIVE' ? 'success' : 'secondary' ?>"><?= e($row['status']) ?></span></td>
            <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="<?= e(app_url('index.php?page=hr/employees&edit=' . $row['id'])) ?>">Edit</a>
                <form method="post" class="d-inline"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= e($row['id']) ?>"><button class="btn btn-sm btn-outline-danger" data-confirm="Nonaktifkan karyawan ini?">Nonaktifkan</button></form></td>
        </tr><?php endforeach; ?>
        </tbody></table>
    </div></div></div>
</div>
