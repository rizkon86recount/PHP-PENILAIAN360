CREATE DATABASE IF NOT EXISTS penilaian_360_akhlak
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE penilaian_360_akhlak;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS notifications;
DROP TABLE IF EXISTS assessment_results;
DROP TABLE IF EXISTS assessment_answers;
DROP TABLE IF EXISTS assessments;
DROP TABLE IF EXISTS rater_assignments;
DROP TABLE IF EXISTS questionnaires;
DROP TABLE IF EXISTS akhlak_values;
DROP TABLE IF EXISTS assessment_periods;
DROP TABLE IF EXISTS employees;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS positions;
DROP TABLE IF EXISTS divisions;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE divisions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL UNIQUE,
    description TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE positions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL UNIQUE,
    level INT NOT NULL DEFAULT 1,
    description TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NULL,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('HR', 'KARYAWAN') NOT NULL,
    status ENUM('ACTIVE', 'INACTIVE') NOT NULL DEFAULT 'ACTIVE',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL UNIQUE,
    employee_number VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    division_id INT NOT NULL,
    position_id INT NOT NULL,
    supervisor_id INT NULL,
    hire_date DATE NULL,
    status ENUM('ACTIVE', 'INACTIVE') NOT NULL DEFAULT 'ACTIVE',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_employees_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    CONSTRAINT fk_employees_division FOREIGN KEY (division_id) REFERENCES divisions(id),
    CONSTRAINT fk_employees_position FOREIGN KEY (position_id) REFERENCES positions(id),
    CONSTRAINT fk_employees_supervisor FOREIGN KEY (supervisor_id) REFERENCES employees(id) ON DELETE SET NULL
) ENGINE=InnoDB;

ALTER TABLE users
    ADD CONSTRAINT fk_users_employee FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE SET NULL;

CREATE TABLE assessment_periods (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    status ENUM('ACTIVE', 'CLOSED') NOT NULL DEFAULT 'ACTIVE',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE akhlak_values (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL UNIQUE,
    description TEXT NULL,
    sort_order INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE questionnaires (
    id INT AUTO_INCREMENT PRIMARY KEY,
    akhlak_value_id INT NOT NULL,
    question_text TEXT NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_questionnaires_akhlak FOREIGN KEY (akhlak_value_id) REFERENCES akhlak_values(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE rater_assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    period_id INT NOT NULL,
    employee_id INT NOT NULL,
    rater_employee_id INT NOT NULL,
    rater_type ENUM('ATASAN', 'PEER', 'BAWAHAN', 'SELF') NOT NULL,
    status ENUM('PENDING', 'DRAFT', 'SUBMITTED') NOT NULL DEFAULT 'PENDING',
    due_date DATE NULL,
    submitted_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_assignments_period FOREIGN KEY (period_id) REFERENCES assessment_periods(id) ON DELETE CASCADE,
    CONSTRAINT fk_assignments_employee FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE,
    CONSTRAINT fk_assignments_rater FOREIGN KEY (rater_employee_id) REFERENCES employees(id) ON DELETE CASCADE,
    UNIQUE KEY uq_assignment (period_id, employee_id, rater_employee_id, rater_type)
) ENGINE=InnoDB;

CREATE TABLE assessments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    assignment_id INT NOT NULL UNIQUE,
    period_id INT NOT NULL,
    employee_id INT NOT NULL,
    rater_employee_id INT NOT NULL,
    rater_type ENUM('ATASAN', 'PEER', 'BAWAHAN', 'SELF') NOT NULL,
    status ENUM('DRAFT', 'SUBMITTED') NOT NULL DEFAULT 'DRAFT',
    total_score DECIMAL(6,2) NOT NULL DEFAULT 0,
    average_score DECIMAL(4,2) NOT NULL DEFAULT 0,
    submitted_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_assessments_assignment FOREIGN KEY (assignment_id) REFERENCES rater_assignments(id) ON DELETE CASCADE,
    CONSTRAINT fk_assessments_period FOREIGN KEY (period_id) REFERENCES assessment_periods(id) ON DELETE CASCADE,
    CONSTRAINT fk_assessments_employee FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE,
    CONSTRAINT fk_assessments_rater FOREIGN KEY (rater_employee_id) REFERENCES employees(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE assessment_answers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    assessment_id INT NOT NULL,
    questionnaire_id INT NOT NULL,
    score TINYINT NOT NULL,
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_answers_assessment FOREIGN KEY (assessment_id) REFERENCES assessments(id) ON DELETE CASCADE,
    CONSTRAINT fk_answers_questionnaire FOREIGN KEY (questionnaire_id) REFERENCES questionnaires(id) ON DELETE CASCADE,
    UNIQUE KEY uq_assessment_question (assessment_id, questionnaire_id),
    CHECK (score BETWEEN 1 AND 5)
) ENGINE=InnoDB;

CREATE TABLE assessment_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    period_id INT NOT NULL,
    employee_id INT NOT NULL,
    atasan_score DECIMAL(4,2) NOT NULL DEFAULT 0,
    peer_score DECIMAL(4,2) NOT NULL DEFAULT 0,
    bawahan_score DECIMAL(4,2) NOT NULL DEFAULT 0,
    self_score DECIMAL(4,2) NOT NULL DEFAULT 0,
    final_score DECIMAL(4,2) NOT NULL DEFAULT 0,
    idp_score DECIMAL(4,2) NOT NULL DEFAULT 0,
    talent_mapping_score DECIMAL(4,2) NOT NULL DEFAULT 0,
    category VARCHAR(50) NOT NULL,
    generated_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_results_period FOREIGN KEY (period_id) REFERENCES assessment_periods(id) ON DELETE CASCADE,
    CONSTRAINT fk_results_employee FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE,
    UNIQUE KEY uq_result_period_employee (period_id, employee_id)
) ENGINE=InnoDB;

CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_notifications_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO divisions (id, name, description) VALUES
(1, 'Human Capital', 'Pengelolaan SDM dan budaya perusahaan'),
(2, 'IT', 'Teknologi informasi dan sistem digital'),
(3, 'Operasional', 'Operasional energi dan layanan lapangan'),
(4, 'Keuangan', 'Keuangan, akuntansi, dan pelaporan');

INSERT INTO positions (id, name, level, description) VALUES
(1, 'Staff', 1, 'Pelaksana operasional'),
(2, 'Supervisor', 2, 'Koordinator tim'),
(3, 'Manager', 3, 'Pengelola unit kerja'),
(4, 'Direktur', 4, 'Pimpinan strategis');

INSERT INTO users (id, employee_id, name, email, password, role, status) VALUES
(1, NULL, 'HR Energi Nusantara', 'hr@energinusantara.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llCk4a15LvkGcGeDU4qW', 'HR', 'ACTIVE'),
(2, NULL, 'Andi Pratama', 'andi@energinusantara.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llCk4a15LvkGcGeDU4qW', 'KARYAWAN', 'ACTIVE'),
(3, NULL, 'Budi Santoso', 'budi@energinusantara.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llCk4a15LvkGcGeDU4qW', 'KARYAWAN', 'ACTIVE'),
(4, NULL, 'Citra Lestari', 'citra@energinusantara.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llCk4a15LvkGcGeDU4qW', 'KARYAWAN', 'ACTIVE'),
(5, NULL, 'Dewi Anggraini', 'dewi@energinusantara.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llCk4a15LvkGcGeDU4qW', 'KARYAWAN', 'ACTIVE'),
(6, NULL, 'Eko Saputra', 'eko@energinusantara.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llCk4a15LvkGcGeDU4qW', 'KARYAWAN', 'ACTIVE');

INSERT INTO employees (id, user_id, employee_number, name, email, division_id, position_id, supervisor_id, hire_date, status) VALUES
(1, 2, 'EN-001', 'Andi Pratama', 'andi@energinusantara.test', 2, 1, 2, '2023-01-10', 'ACTIVE'),
(2, 3, 'EN-002', 'Budi Santoso', 'budi@energinusantara.test', 2, 2, 3, '2020-08-15', 'ACTIVE'),
(3, 4, 'EN-003', 'Citra Lestari', 'citra@energinusantara.test', 3, 3, NULL, '2018-03-01', 'ACTIVE'),
(4, 5, 'EN-004', 'Dewi Anggraini', 'dewi@energinusantara.test', 4, 1, 2, '2022-05-20', 'ACTIVE'),
(5, 6, 'EN-005', 'Eko Saputra', 'eko@energinusantara.test', 2, 1, 2, '2024-02-12', 'ACTIVE');

UPDATE users SET employee_id = 1 WHERE id = 2;
UPDATE users SET employee_id = 2 WHERE id = 3;
UPDATE users SET employee_id = 3 WHERE id = 4;
UPDATE users SET employee_id = 4 WHERE id = 5;
UPDATE users SET employee_id = 5 WHERE id = 6;

INSERT INTO assessment_periods (id, name, start_date, end_date, status) VALUES
(1, 'Semester 1 2026', '2026-01-01', '2026-06-30', 'ACTIVE');

INSERT INTO akhlak_values (id, name, description, sort_order) VALUES
(1, 'Amanah', 'Memegang teguh kepercayaan yang diberikan', 1),
(2, 'Kompeten', 'Terus belajar dan mengembangkan kapabilitas', 2),
(3, 'Harmonis', 'Saling peduli dan menghargai perbedaan', 3),
(4, 'Loyal', 'Berdedikasi dan mengutamakan kepentingan bangsa dan negara', 4),
(5, 'Adaptif', 'Terus berinovasi dan antusias dalam menggerakkan perubahan', 5),
(6, 'Kolaboratif', 'Membangun kerja sama yang sinergis', 6);

INSERT INTO questionnaires (akhlak_value_id, question_text, is_active) VALUES
(1, 'Menepati janji, komitmen, dan tanggung jawab pekerjaan.', 1),
(1, 'Bertindak jujur, transparan, dan dapat dipercaya dalam pekerjaan.', 1),
(1, 'Menjaga kerahasiaan data dan aset perusahaan.', 1),
(2, 'Meningkatkan kompetensi diri sesuai kebutuhan pekerjaan.', 1),
(2, 'Menyelesaikan tugas dengan kualitas dan ketepatan waktu yang baik.', 1),
(2, 'Membagikan pengetahuan untuk mendukung kinerja tim.', 1),
(3, 'Menghargai perbedaan pendapat dan latar belakang rekan kerja.', 1),
(3, 'Membangun komunikasi yang positif dan saling mendukung.', 1),
(3, 'Menjaga suasana kerja yang kondusif.', 1),
(4, 'Mengutamakan kepentingan perusahaan di atas kepentingan pribadi.', 1),
(4, 'Menunjukkan dedikasi dalam mencapai target unit kerja.', 1),
(4, 'Menjaga nama baik perusahaan dalam setiap aktivitas.', 1),
(5, 'Cepat menyesuaikan diri terhadap perubahan proses dan teknologi.', 1),
(5, 'Aktif memberikan ide perbaikan dan inovasi.', 1),
(5, 'Memandang tantangan sebagai peluang untuk berkembang.', 1),
(6, 'Terbuka bekerja sama lintas fungsi untuk mencapai tujuan bersama.', 1),
(6, 'Memberikan dukungan nyata kepada rekan kerja yang membutuhkan.', 1),
(6, 'Mengoptimalkan sumber daya bersama secara efektif.', 1);

INSERT INTO rater_assignments (id, period_id, employee_id, rater_employee_id, rater_type, status, due_date, submitted_at) VALUES
(1, 1, 2, 3, 'ATASAN', 'SUBMITTED', '2026-06-20', '2026-06-05 10:00:00'),
(2, 1, 2, 4, 'PEER', 'SUBMITTED', '2026-06-20', '2026-06-05 11:00:00'),
(3, 1, 2, 1, 'BAWAHAN', 'SUBMITTED', '2026-06-20', '2026-06-05 12:00:00'),
(4, 1, 2, 2, 'SELF', 'SUBMITTED', '2026-06-20', '2026-06-05 13:00:00'),
(5, 1, 1, 2, 'ATASAN', 'PENDING', '2026-06-25', NULL),
(6, 1, 1, 5, 'PEER', 'PENDING', '2026-06-25', NULL),
(7, 1, 1, 1, 'SELF', 'PENDING', '2026-06-25', NULL),
(8, 1, 4, 2, 'ATASAN', 'PENDING', '2026-06-25', NULL);

INSERT INTO assessments (assignment_id, period_id, employee_id, rater_employee_id, rater_type, status, total_score, average_score, submitted_at) VALUES
(1, 1, 2, 3, 'ATASAN', 'SUBMITTED', 81, 4.50, '2026-06-05 10:00:00'),
(2, 1, 2, 4, 'PEER', 'SUBMITTED', 72, 4.00, '2026-06-05 11:00:00'),
(3, 1, 2, 1, 'BAWAHAN', 'SUBMITTED', 75.60, 4.20, '2026-06-05 12:00:00'),
(4, 1, 2, 2, 'SELF', 'SUBMITTED', 72, 4.00, '2026-06-05 13:00:00');

INSERT INTO assessment_results
(period_id, employee_id, atasan_score, peer_score, bawahan_score, self_score, final_score, idp_score, talent_mapping_score, category, generated_at)
VALUES
(1, 2, 4.50, 4.00, 4.20, 4.00, 4.26, 2.56, 1.70, 'Sangat Baik', NOW());

INSERT INTO notifications (user_id, title, message) VALUES
(3, 'Tugas Penilaian Baru', 'Anda memiliki tugas penilaian untuk Semester 1 2026.'),
(6, 'Tugas Penilaian Baru', 'Anda memiliki tugas penilaian peer untuk Andi Pratama.');

