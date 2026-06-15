<?php
require_role('HR');
$stats = [
    'Karyawan' => fetch_one('SELECT COUNT(*) AS total FROM employees WHERE status = "ACTIVE"')['total'] ?? 0,
    'Periode Aktif' => fetch_one('SELECT COUNT(*) AS total FROM assessment_periods WHERE status = "ACTIVE"')['total'] ?? 0,
    'Assignment' => fetch_one('SELECT COUNT(*) AS total FROM rater_assignments')['total'] ?? 0,
    'Submitted' => fetch_one('SELECT COUNT(*) AS total FROM rater_assignments WHERE status = "SUBMITTED"')['total'] ?? 0,
];
$assignmentRows = fetch_all('SELECT status, COUNT(*) AS total FROM rater_assignments GROUP BY status');
$categoryRows = fetch_all('SELECT category, COUNT(*) AS total FROM assessment_results GROUP BY category');
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Dashboard HR</h1>
        <p class="text-muted mb-0">Ringkasan penilaian 360 Core Values AKHLAK.</p>
    </div>
</div>
<div class="row g-3 mb-4">
    <?php foreach ($stats as $label => $value): ?>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="text-muted small"><?= e($label) ?></div>
                <div class="display-6 fw-semibold"><?= e((string) $value) ?></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<div class="row g-3">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h2 class="h5">Status Assignment</h2>
                <canvas id="assignmentChart" height="160"
                    data-labels='<?= e(json_encode(array_column($assignmentRows, 'status'))) ?>'
                    data-values='<?= e(json_encode(array_map('intval', array_column($assignmentRows, 'total')))) ?>'></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h2 class="h5">Kategori Hasil</h2>
                <canvas id="categoryChart" height="160"
                    data-labels='<?= e(json_encode(array_column($categoryRows, 'category'))) ?>'
                    data-values='<?= e(json_encode(array_map('intval', array_column($categoryRows, 'total')))) ?>'></canvas>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const colors = ['#0d6efd', '#20c997', '#ffc107', '#dc3545', '#6f42c1'];
    ['assignmentChart', 'categoryChart'].forEach((id) => {
        const el = document.getElementById(id);
        if (!el || typeof Chart === 'undefined') return;
        new Chart(el, {
            type: id === 'assignmentChart' ? 'doughnut' : 'bar',
            data: { labels: JSON.parse(el.dataset.labels || '[]'), datasets: [{ data: JSON.parse(el.dataset.values || '[]'), backgroundColor: colors }] },
            options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
        });
    });
});
</script>

