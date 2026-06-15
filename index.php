<?php
define('APP_LOADED', true);
if (ob_get_level() === 0) {
    ob_start();
}

require_once __DIR__ . '/includes/functions.php';
require_login();

$user = current_user();
$defaultPage = $user['role'] === 'HR' ? 'hr/dashboard' : 'karyawan/dashboard';
$page = $_GET['page'] ?? $defaultPage;

$allowed = $user['role'] === 'HR'
    ? ['hr/dashboard', 'hr/employees', 'hr/divisions', 'hr/positions', 'hr/periods', 'hr/akhlak_values', 'hr/questionnaires', 'hr/rater_assignments', 'hr/reports', 'karyawan/dashboard', 'karyawan/my_assignments', 'karyawan/assessment_form', 'karyawan/assessment_history', 'karyawan/my_results']
    : ['karyawan/dashboard', 'karyawan/my_assignments', 'karyawan/assessment_form', 'karyawan/assessment_history', 'karyawan/my_results'];

if (!in_array($page, $allowed, true)) {
    redirect('index.php?page=' . $defaultPage);
}

if ($page === 'hr/reports' && isset($_GET['export'])) {
    require_role('HR');
    include __DIR__ . '/pages/hr/reports.php';
    exit;
}

include __DIR__ . '/includes/header.php';
include __DIR__ . '/pages/' . $page . '.php';
include __DIR__ . '/includes/footer.php';
