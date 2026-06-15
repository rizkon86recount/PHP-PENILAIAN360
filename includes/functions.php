<?php
require_once __DIR__ . '/auth.php';

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function app_url(string $path = ''): string
{
    $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
    $base = $base === '/' ? '' : $base;
    return $base . '/' . ltrim($path, '/');
}

function redirect(string $path): void
{
    header('Location: ' . app_url($path));
    exit;
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

function fetch_all(string $sql, array $params = []): array
{
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function fetch_one(string $sql, array $params = []): ?array
{
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $row = $stmt->fetch();
    return $row ?: null;
}

function execute_query(string $sql, array $params = []): bool
{
    global $pdo;
    $stmt = $pdo->prepare($sql);
    return $stmt->execute($params);
}

function score_category(float $score): string
{
    if ($score >= 4.21) {
        return 'Sangat Baik';
    }
    if ($score >= 3.41) {
        return 'Baik';
    }
    if ($score >= 2.61) {
        return 'Cukup';
    }
    if ($score >= 1.81) {
        return 'Kurang';
    }
    if ($score >= 1.00) {
        return 'Sangat Kurang';
    }
    return 'Belum Dinilai';
}

function active_period(): ?array
{
    return fetch_one('SELECT * FROM assessment_periods WHERE status = "ACTIVE" ORDER BY start_date DESC LIMIT 1');
}

function employee_options(): array
{
    return fetch_all('
        SELECT e.*, d.name AS division_name, p.name AS position_name
        FROM employees e
        LEFT JOIN divisions d ON d.id = e.division_id
        LEFT JOIN positions p ON p.id = e.position_id
        WHERE e.status = "ACTIVE"
        ORDER BY e.name
    ');
}

function recalculate_results(?int $periodId = null): int
{
    global $pdo;

    $periodClause = $periodId ? 'WHERE ap.id = ?' : '';
    $periods = fetch_all("SELECT ap.* FROM assessment_periods ap {$periodClause}", $periodId ? [$periodId] : []);
    $count = 0;

    foreach ($periods as $period) {
        $employees = fetch_all('SELECT id FROM employees WHERE status = "ACTIVE"');
        foreach ($employees as $employee) {
            $scores = ['ATASAN' => 0, 'PEER' => 0, 'BAWAHAN' => 0, 'SELF' => 0];
            $rows = fetch_all('
                SELECT rater_type, AVG(average_score) AS score
                FROM assessments
                WHERE period_id = ? AND employee_id = ? AND status = "SUBMITTED"
                GROUP BY rater_type
            ', [(int) $period['id'], (int) $employee['id']]);

            foreach ($rows as $row) {
                $scores[$row['rater_type']] = round((float) $row['score'], 2);
            }

            $final = round(($scores['ATASAN'] * 0.40) + ($scores['PEER'] * 0.20) + ($scores['BAWAHAN'] * 0.30) + ($scores['SELF'] * 0.10), 2);
            $idp = round($final * 0.60, 2);
            $talent = round($final * 0.40, 2);
            $category = score_category($final);

            $stmt = $pdo->prepare('
                INSERT INTO assessment_results
                    (period_id, employee_id, atasan_score, peer_score, bawahan_score, self_score, final_score, idp_score, talent_mapping_score, category, generated_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
                ON DUPLICATE KEY UPDATE
                    atasan_score = VALUES(atasan_score),
                    peer_score = VALUES(peer_score),
                    bawahan_score = VALUES(bawahan_score),
                    self_score = VALUES(self_score),
                    final_score = VALUES(final_score),
                    idp_score = VALUES(idp_score),
                    talent_mapping_score = VALUES(talent_mapping_score),
                    category = VALUES(category),
                    generated_at = NOW()
            ');
            $stmt->execute([(int) $period['id'], (int) $employee['id'], $scores['ATASAN'], $scores['PEER'], $scores['BAWAHAN'], $scores['SELF'], $final, $idp, $talent, $category]);
            $count++;
        }
    }

    return $count;
}

function upsert_assessment(int $assignmentId, array $scores, array $notes, string $status): void
{
    global $pdo;

    $assignment = fetch_one('SELECT * FROM rater_assignments WHERE id = ?', [$assignmentId]);
    if (!$assignment) {
        throw new RuntimeException('Assignment tidak ditemukan.');
    }

    $scoreValues = array_map('intval', array_values($scores));
    $average = count($scoreValues) ? round(array_sum($scoreValues) / count($scoreValues), 2) : 0;

    $pdo->beginTransaction();
    try {
        $assessment = fetch_one('SELECT * FROM assessments WHERE assignment_id = ?', [$assignmentId]);
        if ($assessment) {
            execute_query('
                UPDATE assessments
                SET status = ?, total_score = ?, average_score = ?, submitted_at = IF(? = "SUBMITTED", NOW(), submitted_at)
                WHERE id = ?
            ', [$status, array_sum($scoreValues), $average, $status, (int) $assessment['id']]);
            $assessmentId = (int) $assessment['id'];
            execute_query('DELETE FROM assessment_answers WHERE assessment_id = ?', [$assessmentId]);
        } else {
            execute_query('
                INSERT INTO assessments
                    (assignment_id, period_id, employee_id, rater_employee_id, rater_type, status, total_score, average_score, submitted_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, IF(? = "SUBMITTED", NOW(), NULL))
            ', [
                $assignmentId,
                (int) $assignment['period_id'],
                (int) $assignment['employee_id'],
                (int) $assignment['rater_employee_id'],
                $assignment['rater_type'],
                $status,
                array_sum($scoreValues),
                $average,
                $status,
            ]);
            $assessmentId = (int) $pdo->lastInsertId();
        }

        $answerStmt = $pdo->prepare('
            INSERT INTO assessment_answers (assessment_id, questionnaire_id, score, notes)
            VALUES (?, ?, ?, ?)
        ');
        foreach ($scores as $questionId => $score) {
            $answerStmt->execute([$assessmentId, (int) $questionId, (int) $score, trim($notes[$questionId] ?? '') ?: null]);
        }

        execute_query('UPDATE rater_assignments SET status = ?, submitted_at = IF(? = "SUBMITTED", NOW(), submitted_at) WHERE id = ?', [$status, $status, $assignmentId]);
        if ($status === 'SUBMITTED') {
            recalculate_results((int) $assignment['period_id']);
        }
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

