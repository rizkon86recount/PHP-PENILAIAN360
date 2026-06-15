<?php
require_employee_participant();
$employeeId = (int) current_user()['employee_id'];
$rows = fetch_all('
    SELECT ra.*, ap.name AS period_name, e.name AS employee_name, d.name AS division_name, p.name AS position_name
    FROM rater_assignments ra
    JOIN assessment_periods ap ON ap.id = ra.period_id
    JOIN employees e ON e.id = ra.employee_id
    LEFT JOIN divisions d ON d.id = e.division_id
    LEFT JOIN positions p ON p.id = e.position_id
    WHERE ra.rater_employee_id = ?
    ORDER BY FIELD(ra.status, "PENDING", "DRAFT", "SUBMITTED"), ra.due_date ASC
', [$employeeId]);
?>
<h1 class="h3 mb-3">Daftar Tugas Penilaian</h1>
<div class="card border-0 shadow-sm"><div class="card-body table-responsive">
    <table class="table align-middle"><thead><tr><th>Periode</th><th>Karyawan Dinilai</th><th>Divisi</th><th>Jabatan</th><th>Jenis</th><th>Due</th><th>Status</th><th class="text-end">Aksi</th></tr></thead><tbody>
    <?php foreach ($rows as $row): ?><tr>
        <td><?= e($row['period_name']) ?></td><td><?= e($row['employee_name']) ?></td><td><?= e($row['division_name']) ?></td><td><?= e($row['position_name']) ?></td><td><?= e($row['rater_type']) ?></td><td><?= e($row['due_date']) ?></td>
        <td><span class="badge text-bg-<?= $row['status'] === 'SUBMITTED' ? 'success' : ($row['status'] === 'DRAFT' ? 'warning' : 'secondary') ?>"><?= e($row['status']) ?></span></td>
        <td class="text-end"><?php if ($row['status'] === 'SUBMITTED'): ?><span class="text-muted small">Final</span><?php else: ?><a class="btn btn-sm btn-primary" href="<?= e(app_url('index.php?page=karyawan/assessment_form&id=' . $row['id'])) ?>">Isi Penilaian</a><?php endif; ?></td>
    </tr><?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="8" class="text-center text-muted">Tidak ada assignment untuk Anda.</td></tr><?php endif; ?>
    </tbody></table>
</div></div>
