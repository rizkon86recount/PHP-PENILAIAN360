<?php
$role = current_user()['role'] ?? '';
$page = $_GET['page'] ?? '';
$menus = $role === 'HR'
    ? [
        'hr/dashboard' => ['Dashboard', 'bi-speedometer2'],
        'hr/employees' => ['Karyawan', 'bi-people'],
        'hr/divisions' => ['Divisi', 'bi-diagram-3'],
        'hr/positions' => ['Jabatan', 'bi-briefcase'],
        'hr/periods' => ['Periode', 'bi-calendar-range'],
        'hr/akhlak_values' => ['Nilai AKHLAK', 'bi-stars'],
        'hr/questionnaires' => ['Kuesioner', 'bi-ui-checks'],
        'hr/rater_assignments' => ['Mapping Penilai', 'bi-person-check'],
        'hr/reports' => ['Laporan', 'bi-file-earmark-bar-graph'],
    ]
    : [
        'karyawan/dashboard' => ['Dashboard', 'bi-speedometer2'],
        'karyawan/my_assignments' => ['Tugas Penilaian', 'bi-list-task'],
        'karyawan/assessment_history' => ['Riwayat', 'bi-clock-history'],
        'karyawan/my_results' => ['Hasil Saya', 'bi-graph-up-arrow'],
    ];

if ($role === 'HR' && !empty(current_user()['employee_id'])) {
    $menus['karyawan/my_assignments'] = ['Tugas Saya', 'bi-list-task'];
    $menus['karyawan/assessment_history'] = ['Riwayat Saya', 'bi-clock-history'];
    $menus['karyawan/my_results'] = ['Hasil Saya', 'bi-graph-up-arrow'];
}
?>
<aside class="app-sidebar">
    <div class="sidebar-title">Menu</div>
    <nav class="nav flex-column gap-1">
        <?php foreach ($menus as $key => [$label, $icon]): ?>
            <a class="nav-link <?= $page === $key ? 'active' : '' ?>" href="<?= e(app_url('index.php?page=' . $key)) ?>">
                <i class="bi <?= e($icon) ?>"></i>
                <span><?= e($label) ?></span>
            </a>
        <?php endforeach; ?>
    </nav>
</aside>
