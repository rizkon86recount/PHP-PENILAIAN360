<?php
require_employee_participant();
$employeeId = (int) current_user()['employee_id'];
$rows = fetch_all('
    SELECT a.*, ap.name AS period_name, e.name AS employee_name
    FROM assessments a
    JOIN assessment_periods ap ON ap.id = a.period_id
    JOIN employees e ON e.id = a.employee_id
    WHERE a.rater_employee_id = ?
    ORDER BY a.created_at DESC
', [$employeeId]);
?>
<h1 class="h3 mb-3">Riwayat Penilaian</h1>
<div class="card border-0 shadow-sm"><div class="card-body table-responsive">
    <table class="table align-middle"><thead><tr><th>Tanggal</th><th>Periode</th><th>Dinilai</th><th>Jenis</th><th>Rata-rata</th><th>Status</th></tr></thead><tbody>
    <?php foreach ($rows as $row): ?><tr><td><?= e($row['created_at']) ?></td><td><?= e($row['period_name']) ?></td><td><?= e($row['employee_name']) ?></td><td><?= e($row['rater_type']) ?></td><td><?= e($row['average_score']) ?></td><td><?= e($row['status']) ?></td></tr><?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="6" class="text-center text-muted">Belum ada riwayat penilaian.</td></tr><?php endif; ?>
    </tbody></table>
</div></div>
