<?php
require_role('HR');

if (isset($_POST['recalculate'])) {
    $count = recalculate_results(!empty($_POST['period_id']) ? (int) $_POST['period_id'] : null);
    flash('success', "Generate/recalculate selesai untuk {$count} hasil karyawan.");
    redirect('index.php?page=hr/reports');
}

$selectedPeriod = $_GET['period_id'] ?? '';
$periods = fetch_all('SELECT * FROM assessment_periods ORDER BY start_date DESC');
$params = [];
$where = '';
if ($selectedPeriod !== '') {
    $where = 'WHERE ar.period_id = ?';
    $params[] = (int) $selectedPeriod;
}

$rows = fetch_all("
    SELECT ar.*, ap.name AS period_name, e.employee_number, e.name AS employee_name, d.name AS division_name, p.name AS position_name
    FROM assessment_results ar
    JOIN assessment_periods ap ON ap.id = ar.period_id
    JOIN employees e ON e.id = ar.employee_id
    LEFT JOIN divisions d ON d.id = e.division_id
    LEFT JOIN positions p ON p.id = e.position_id
    {$where}
    ORDER BY ap.start_date DESC, e.name
", $params);

if (isset($_GET['export'])) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=laporan_penilaian_360.csv');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Periode', 'NIK', 'Nama', 'Divisi', 'Jabatan', 'Atasan', 'Peer', 'Bawahan', 'Self', 'Final', 'IDP', 'Talent Mapping', 'Kategori']);
    foreach ($rows as $row) {
        fputcsv($out, [$row['period_name'], $row['employee_number'], $row['employee_name'], $row['division_name'], $row['position_name'], $row['atasan_score'], $row['peer_score'], $row['bawahan_score'], $row['self_score'], $row['final_score'], $row['idp_score'], $row['talent_mapping_score'], $row['category']]);
    }
    fclose($out);
    exit;
}
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Laporan Hasil Penilaian</h1>
    <div class="no-print">
        <a class="btn btn-outline-success" href="<?= e(app_url('index.php?page=hr/reports&export=1' . ($selectedPeriod !== '' ? '&period_id=' . (int) $selectedPeriod : ''))) ?>"><i class="bi bi-download"></i> Export CSV</a>
        <button class="btn btn-outline-secondary" onclick="window.print()"><i class="bi bi-printer"></i> Print</button>
    </div>
</div>
<div class="card border-0 shadow-sm mb-3 no-print"><div class="card-body">
    <div class="row g-2 align-items-end">
        <div class="col-md-5">
            <form method="get">
                <input type="hidden" name="page" value="hr/reports">
                <label class="form-label">Filter Periode</label>
                <select name="period_id" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Periode</option>
                    <?php foreach ($periods as $period): ?><option value="<?= e($period['id']) ?>" <?= (string) $selectedPeriod === (string) $period['id'] ? 'selected' : '' ?>><?= e($period['name']) ?></option><?php endforeach; ?>
                </select>
            </form>
        </div>
        <div class="col-md-7 text-md-end">
            <form method="post" class="d-inline">
                <input type="hidden" name="period_id" value="<?= e($selectedPeriod) ?>">
                <button class="btn btn-primary" name="recalculate" value="1"><i class="bi bi-arrow-clockwise"></i> Generate/Recalculate Hasil</button>
            </form>
        </div>
    </div>
</div></div>
<div class="card border-0 shadow-sm"><div class="card-body table-responsive">
    <table class="table table-bordered align-middle">
        <thead><tr><th>Periode</th><th>NIK</th><th>Nama</th><th>Divisi</th><th>Jabatan</th><th>Atasan</th><th>Peer</th><th>Bawahan</th><th>Self</th><th>Final</th><th>IDP</th><th>Talent</th><th>Kategori</th></tr></thead>
        <tbody>
        <?php foreach ($rows as $row): ?><tr>
            <td><?= e($row['period_name']) ?></td><td><?= e($row['employee_number']) ?></td><td><?= e($row['employee_name']) ?></td><td><?= e($row['division_name']) ?></td><td><?= e($row['position_name']) ?></td>
            <td><?= e($row['atasan_score']) ?></td><td><?= e($row['peer_score']) ?></td><td><?= e($row['bawahan_score']) ?></td><td><?= e($row['self_score']) ?></td><td class="fw-semibold"><?= e($row['final_score']) ?></td><td><?= e($row['idp_score']) ?></td><td><?= e($row['talent_mapping_score']) ?></td><td><?= e($row['category']) ?></td>
        </tr><?php endforeach; ?>
        <?php if (!$rows): ?><tr><td colspan="13" class="text-center text-muted">Belum ada hasil. Klik Generate/Recalculate setelah ada penilaian submitted.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div></div>

