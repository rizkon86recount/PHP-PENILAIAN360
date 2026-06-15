<?php
require_employee_participant();
$employeeId = (int) current_user()['employee_id'];
$stats = [
    'Tugas Pending' => fetch_one('SELECT COUNT(*) AS total FROM rater_assignments WHERE rater_employee_id = ? AND status = "PENDING"', [$employeeId])['total'] ?? 0,
    'Draft' => fetch_one('SELECT COUNT(*) AS total FROM rater_assignments WHERE rater_employee_id = ? AND status = "DRAFT"', [$employeeId])['total'] ?? 0,
    'Submitted' => fetch_one('SELECT COUNT(*) AS total FROM rater_assignments WHERE rater_employee_id = ? AND status = "SUBMITTED"', [$employeeId])['total'] ?? 0,
];
$tasks = fetch_all('
    SELECT ra.*, ap.name AS period_name, e.name AS employee_name
    FROM rater_assignments ra
    JOIN assessment_periods ap ON ap.id = ra.period_id
    JOIN employees e ON e.id = ra.employee_id
    WHERE ra.rater_employee_id = ? AND ra.status != "SUBMITTED"
    ORDER BY ra.due_date ASC
    LIMIT 5
', [$employeeId]);
?>
<h1 class="h3 mb-3">Dashboard Karyawan</h1>
<div class="row g-3 mb-4">
    <?php foreach ($stats as $label => $value): ?>
        <div class="col-md-4"><div class="stat-card"><div class="text-muted small"><?= e($label) ?></div><div class="display-6 fw-semibold"><?= e((string) $value) ?></div></div></div>
    <?php endforeach; ?>
</div>
<div class="card border-0 shadow-sm"><div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h5 mb-0">Tugas Terdekat</h2>
        <a class="btn btn-sm btn-outline-primary" href="<?= e(app_url('index.php?page=karyawan/my_assignments')) ?>">Lihat Semua</a>
    </div>
    <div class="table-responsive"><table class="table align-middle">
        <thead><tr><th>Periode</th><th>Dinilai</th><th>Jenis</th><th>Due</th><th>Status</th><th></th></tr></thead><tbody>
        <?php foreach ($tasks as $task): ?><tr>
            <td><?= e($task['period_name']) ?></td><td><?= e($task['employee_name']) ?></td><td><?= e($task['rater_type']) ?></td><td><?= e($task['due_date']) ?></td><td><?= e($task['status']) ?></td>
            <td class="text-end"><a class="btn btn-sm btn-primary" href="<?= e(app_url('index.php?page=karyawan/assessment_form&id=' . $task['id'])) ?>">Isi</a></td>
        </tr><?php endforeach; ?>
        <?php if (!$tasks): ?><tr><td colspan="6" class="text-center text-muted">Tidak ada tugas aktif.</td></tr><?php endif; ?>
        </tbody>
    </table></div>
</div></div>
