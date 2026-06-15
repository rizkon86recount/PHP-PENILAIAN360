<?php
require_employee_participant();
$employeeId = (int) current_user()['employee_id'];
$rows = fetch_all('
    SELECT ar.*, ap.name AS period_name
    FROM assessment_results ar
    JOIN assessment_periods ap ON ap.id = ar.period_id
    WHERE ar.employee_id = ?
    ORDER BY ap.start_date DESC
', [$employeeId]);
?>
<h1 class="h3 mb-3">Hasil Penilaian Pribadi</h1>
<div class="card border-0 shadow-sm"><div class="card-body table-responsive">
    <table class="table table-bordered align-middle"><thead><tr><th>Periode</th><th>Atasan</th><th>Peer</th><th>Bawahan</th><th>Self</th><th>Final</th><th>IDP</th><th>Talent Mapping</th><th>Kategori</th></tr></thead><tbody>
    <?php foreach ($rows as $row): ?><tr>
        <td><?= e($row['period_name']) ?></td><td><?= e($row['atasan_score']) ?></td><td><?= e($row['peer_score']) ?></td><td><?= e($row['bawahan_score']) ?></td><td><?= e($row['self_score']) ?></td><td class="fw-semibold"><?= e($row['final_score']) ?></td><td><?= e($row['idp_score']) ?></td><td><?= e($row['talent_mapping_score']) ?></td><td><?= e($row['category']) ?></td>
    </tr><?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="9" class="text-center text-muted">Hasil belum tersedia. HR perlu generate/recalculate setelah penilaian submitted.</td></tr><?php endif; ?>
    </tbody></table>
</div></div>
