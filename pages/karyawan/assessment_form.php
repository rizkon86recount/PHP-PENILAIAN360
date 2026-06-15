<?php
require_employee_participant();
$employeeId = (int) current_user()['employee_id'];
$assignmentId = (int) ($_GET['id'] ?? 0);
$assignment = fetch_one('
    SELECT ra.*, ap.name AS period_name, e.name AS employee_name, e.employee_number, d.name AS division_name, p.name AS position_name
    FROM rater_assignments ra
    JOIN assessment_periods ap ON ap.id = ra.period_id
    JOIN employees e ON e.id = ra.employee_id
    LEFT JOIN divisions d ON d.id = e.division_id
    LEFT JOIN positions p ON p.id = e.position_id
    WHERE ra.id = ? AND ra.rater_employee_id = ?
', [$assignmentId, $employeeId]);

if (!$assignment) {
    flash('danger', 'Assignment tidak ditemukan atau bukan milik Anda.');
    redirect('index.php?page=karyawan/my_assignments');
}
if ($assignment['status'] === 'SUBMITTED') {
    flash('warning', 'Penilaian yang sudah SUBMITTED tidak bisa diedit.');
    redirect('index.php?page=karyawan/my_assignments');
}

$assessment = fetch_one('SELECT * FROM assessments WHERE assignment_id = ?', [$assignmentId]);
$savedAnswers = [];
if ($assessment) {
    foreach (fetch_all('SELECT * FROM assessment_answers WHERE assessment_id = ?', [(int) $assessment['id']]) as $answer) {
        $savedAnswers[(int) $answer['questionnaire_id']] = $answer;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $scores = $_POST['scores'] ?? [];
    $notes = $_POST['notes'] ?? [];
    $status = ($_POST['action'] ?? '') === 'submit' ? 'SUBMITTED' : 'DRAFT';
    $questionIds = array_column(fetch_all('SELECT id FROM questionnaires WHERE is_active = 1'), 'id');
    $validQuestionIds = array_flip(array_map('strval', $questionIds));
    $scores = array_intersect_key($scores, $validQuestionIds);
    $notes = array_intersect_key($notes, $validQuestionIds);
    foreach ($scores as $questionId => $score) {
        if ((int) $score < 1 || (int) $score > 5) {
            flash('danger', 'Skor harus berada pada rentang 1-5.');
            redirect('index.php?page=karyawan/assessment_form&id=' . $assignmentId);
        }
    }
    if ($status === 'SUBMITTED') {
        foreach ($questionIds as $questionId) {
            if (!isset($scores[$questionId])) {
                flash('danger', 'Semua pertanyaan wajib diberi skor 1-5 sebelum submit final.');
                redirect('index.php?page=karyawan/assessment_form&id=' . $assignmentId);
            }
        }
        if (count($scores) !== count($questionIds)) {
            flash('danger', 'Semua pertanyaan wajib diberi skor 1-5.');
            redirect('index.php?page=karyawan/assessment_form&id=' . $assignmentId);
        }
    }
    upsert_assessment($assignmentId, $scores, $notes, $status);
    flash('success', $status === 'SUBMITTED' ? 'Penilaian final berhasil dikirim.' : 'Draft penilaian disimpan.');
    redirect('index.php?page=karyawan/my_assignments');
}

$groups = fetch_all('
    SELECT q.*, a.name AS value_name, a.sort_order
    FROM questionnaires q
    JOIN akhlak_values a ON a.id = q.akhlak_value_id
    WHERE q.is_active = 1
    ORDER BY a.sort_order, q.id
');
?>
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h1 class="h3 mb-1">Form Penilaian</h1>
        <p class="text-muted mb-0"><?= e($assignment['period_name']) ?> · <?= e($assignment['rater_type']) ?></p>
    </div>
    <a class="btn btn-outline-secondary" href="<?= e(app_url('index.php?page=karyawan/my_assignments')) ?>">Kembali</a>
</div>
<div class="card border-0 shadow-sm mb-3"><div class="card-body">
    <div class="row g-2">
        <div class="col-md-3"><div class="text-muted small">NIK</div><div class="fw-semibold"><?= e($assignment['employee_number']) ?></div></div>
        <div class="col-md-3"><div class="text-muted small">Karyawan Dinilai</div><div class="fw-semibold"><?= e($assignment['employee_name']) ?></div></div>
        <div class="col-md-3"><div class="text-muted small">Divisi</div><div class="fw-semibold"><?= e($assignment['division_name']) ?></div></div>
        <div class="col-md-3"><div class="text-muted small">Jabatan</div><div class="fw-semibold"><?= e($assignment['position_name']) ?></div></div>
    </div>
</div></div>
<form method="post">
    <?php $currentValue = ''; foreach ($groups as $question): ?>
        <?php if ($currentValue !== $question['value_name']): $currentValue = $question['value_name']; ?>
            <h2 class="h5 mt-4 mb-2"><?= e($currentValue) ?></h2>
        <?php endif; ?>
        <div class="card border-0 shadow-sm mb-3"><div class="card-body">
            <p class="fw-semibold"><?= e($question['question_text']) ?></p>
            <div class="score-radio btn-group mb-3" role="group">
                <?php for ($i = 1; $i <= 5; $i++): $checked = (int) ($savedAnswers[(int) $question['id']]['score'] ?? 0) === $i; ?>
                    <input type="radio" class="btn-check" name="scores[<?= e($question['id']) ?>]" id="q<?= e($question['id']) ?>s<?= $i ?>" value="<?= $i ?>" <?= $checked ? 'checked' : '' ?>>
                    <label class="btn btn-outline-primary" for="q<?= e($question['id']) ?>s<?= $i ?>"><?= $i ?></label>
                <?php endfor; ?>
            </div>
            <textarea class="form-control" name="notes[<?= e($question['id']) ?>]" rows="2" placeholder="Catatan opsional"><?= e($savedAnswers[(int) $question['id']]['notes'] ?? '') ?></textarea>
        </div></div>
    <?php endforeach; ?>
    <div class="d-flex gap-2 justify-content-end sticky-bottom bg-white border-top p-3">
        <button class="btn btn-outline-primary" name="action" value="draft" formnovalidate>Simpan Draft</button>
        <button class="btn btn-primary" name="action" value="submit" data-confirm="Submit final? Setelah SUBMITTED, penilaian tidak bisa diedit.">Submit Final</button>
    </div>
</form>
