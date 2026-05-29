CREATE DATABASE IF NOT EXISTS stuca CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE stuca;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS sms_notifications;
DROP TABLE IF EXISTS communication_messages;
DROP TABLE IF EXISTS communication_channels;
DROP TABLE IF EXISTS announcements;
DROP TABLE IF EXISTS timetable;
DROP TABLE IF EXISTS results;
DROP TABLE IF EXISTS past_papers;
DROP TABLE IF EXISTS study_materials;
DROP TABLE IF EXISTS assignments;
DROP TABLE IF EXISTS enrollments;
DROP TABLE IF EXISTS modules;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('student', 'lecturer', 'admin') NOT NULL DEFAULT 'student',
    program VARCHAR(160) NULL,
    class_group VARCHAR(60) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE modules (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(30) NOT NULL UNIQUE,
    module_name VARCHAR(160) NOT NULL,
    lecturer VARCHAR(120) NOT NULL,
    semester VARCHAR(40) NOT NULL,
    credits TINYINT UNSIGNED NOT NULL DEFAULT 3,
    ca_score TINYINT UNSIGNED NOT NULL DEFAULT 0,
    ue_score TINYINT UNSIGNED NOT NULL DEFAULT 0,
    description TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE enrollments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    module_id INT UNSIGNED NOT NULL,
    academic_year VARCHAR(20) NOT NULL DEFAULT '2025/26',
    UNIQUE KEY unique_enrollment (user_id, module_id, academic_year),
    CONSTRAINT fk_enrollments_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_enrollments_module FOREIGN KEY (module_id) REFERENCES modules(id) ON DELETE CASCADE
);

CREATE TABLE assignments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    module_id INT UNSIGNED NOT NULL,
    title VARCHAR(180) NOT NULL,
    lecturer VARCHAR(120) NOT NULL,
    deadline DATE NOT NULL,
    submission_type VARCHAR(60) NOT NULL,
    status VARCHAR(40) NOT NULL DEFAULT 'Open',
    semester VARCHAR(40) NOT NULL,
    instructions TEXT NULL,
    file_path VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_assignments_module FOREIGN KEY (module_id) REFERENCES modules(id) ON DELETE CASCADE
);

CREATE TABLE study_materials (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    module_id INT UNSIGNED NOT NULL,
    file_name VARCHAR(180) NOT NULL,
    file_path VARCHAR(255) NULL,
    file_size VARCHAR(40) NULL,
    file_type VARCHAR(40) NOT NULL DEFAULT 'PDF',
    semester VARCHAR(40) NOT NULL,
    uploaded_by INT UNSIGNED NULL,
    date_uploaded TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_materials_module FOREIGN KEY (module_id) REFERENCES modules(id) ON DELETE CASCADE,
    CONSTRAINT fk_materials_user FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE past_papers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    module_id INT UNSIGNED NOT NULL,
    academic_year VARCHAR(20) NOT NULL,
    study_year VARCHAR(40) NOT NULL,
    semester VARCHAR(40) NOT NULL,
    exam_type VARCHAR(60) NOT NULL,
    file_path VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_papers_module FOREIGN KEY (module_id) REFERENCES modules(id) ON DELETE CASCADE
);

CREATE TABLE results (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    module_id INT UNSIGNED NOT NULL,
    semester VARCHAR(40) NOT NULL,
    ca_score TINYINT UNSIGNED NOT NULL,
    ue_score TINYINT UNSIGNED NOT NULL,
    total TINYINT UNSIGNED NOT NULL,
    grade VARCHAR(8) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Pass',
    released_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_results_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_results_module FOREIGN KEY (module_id) REFERENCES modules(id) ON DELETE CASCADE
);

CREATE TABLE timetable (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    module_id INT UNSIGNED NOT NULL,
    day VARCHAR(20) NOT NULL,
    time_slot VARCHAR(40) NOT NULL,
    lecturer VARCHAR(120) NOT NULL,
    room VARCHAR(60) NOT NULL,
    class_group VARCHAR(60) NOT NULL DEFAULT 'OD23IT',
    CONSTRAINT fk_timetable_module FOREIGN KEY (module_id) REFERENCES modules(id) ON DELETE CASCADE
);

CREATE TABLE announcements (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    body TEXT NOT NULL,
    author VARCHAR(120) NOT NULL,
    class_group VARCHAR(60) NOT NULL DEFAULT 'OD23IT',
    date_posted DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE communication_channels (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    class_group VARCHAR(60) NOT NULL UNIQUE,
    title VARCHAR(160) NOT NULL,
    created_by INT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_channels_creator FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE communication_messages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    channel_id INT UNSIGNED NOT NULL,
    sender_id INT UNSIGNED NOT NULL,
    body TEXT NOT NULL,
    can_reply BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_messages_channel FOREIGN KEY (channel_id) REFERENCES communication_channels(id) ON DELETE CASCADE,
    CONSTRAINT fk_messages_sender FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE sms_notifications (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NULL,
    phone_number VARCHAR(40) NOT NULL,
    message VARCHAR(320) NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'queued',
    scheduled_for DATETIME NULL,
    sent_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_sms_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

INSERT INTO users (id, name, email, password_hash, role, program, class_group) VALUES
(1, 'John Doe', 'student@stuca.local', '$2y$12$RGNXNhR0KVrP1uJK6c6Ub.TZ572/4R0B/x/noILYJcioMW/tmjcUG', 'student', 'Diploma in Information Technology', 'OD23IT'),
(2, 'Mr. John', 'lecturer@stuca.local', '$2y$12$RGNXNhR0KVrP1uJK6c6Ub.TZ572/4R0B/x/noILYJcioMW/tmjcUG', 'lecturer', 'School of Computing', 'Lecturer'),
(3, 'Admin User', 'admin@stuca.local', '$2y$12$RGNXNhR0KVrP1uJK6c6Ub.TZ572/4R0B/x/noILYJcioMW/tmjcUG', 'admin', 'Academic Registry', 'Admin');

INSERT INTO modules (id, code, module_name, lecturer, semester, credits, ca_score, ue_score, description) VALUES
(1, 'ITP101', 'Programming 101', 'Mr. Ali', 'Semester 1', 4, 47, 32, 'Programming fundamentals, problem solving, and structured logic.'),
(2, 'ITP102', 'Web Development', 'Mr. John', 'Semester 2', 4, 52, 35, 'Frontend and backend web application development with practical projects.'),
(3, 'ITP103', 'Database Systems', 'Dr. Mussa', 'Semester 2', 4, 45, 30, 'Concepts of database design and SQL for data management.'),
(4, 'ITP104', 'Computer Networks', 'Dr. Neema', 'Semester 1', 3, 49, 34, 'Network models, routing basics, and campus network administration.');

INSERT INTO enrollments (user_id, module_id, academic_year) VALUES
(1, 1, '2025/26'),
(1, 2, '2025/26'),
(1, 3, '2025/26'),
(1, 4, '2025/26');

INSERT INTO assignments (module_id, title, lecturer, deadline, submission_type, status, semester, instructions) VALUES
(3, 'Database Design Assignment', 'Dr. Mussa', '2026-04-20', 'Hard Copy', 'Open', 'Semester 2', 'Submit an ERD and normalized schema.'),
(2, 'Web Development Project', 'Mr. John', '2026-04-15', 'Hard Copy', 'Submitted', 'Semester 2', 'Build a responsive academic portal module.'),
(1, 'Programming Task 3', 'Mr. Ali', '2026-04-25', 'Online / Email', 'Open', 'Semester 1', 'Solve the provided algorithm practice set.'),
(2, 'JavaScript Exercise', 'Mr. John', '2026-03-25', 'Hard Copy', 'Closed', 'Semester 2', 'Complete DOM interaction tasks.');

INSERT INTO study_materials (module_id, file_name, file_path, file_size, file_type, semester, uploaded_by, date_uploaded) VALUES
(2, 'Lecture Notes - Web Development.pdf', 'uploads/web-dev-notes.pdf', '1.8 MB', 'PDF', 'Semester 2', 2, CURRENT_TIMESTAMP - INTERVAL 2 DAY),
(3, 'Database Systems Tutorial.pdf', 'uploads/database-tutorial.pdf', '2.1 MB', 'PDF', 'Semester 2', 2, CURRENT_TIMESTAMP - INTERVAL 5 DAY),
(1, 'Introduction to Python Guide.pdf', 'uploads/python-guide.pdf', '1.4 MB', 'PDF', 'Semester 1', 2, CURRENT_TIMESTAMP - INTERVAL 9 DAY),
(2, 'HTML & CSS Guide.pdf', 'uploads/html-css-guide.pdf', '980 KB', 'PDF', 'Semester 2', 2, CURRENT_TIMESTAMP - INTERVAL 10 DAY),
(1, 'Programming 101 - Week 2 Slides.pdf', 'uploads/programming-week-2.pdf', '3.2 MB', 'Slides', 'Semester 1', 2, CURRENT_TIMESTAMP - INTERVAL 12 DAY),
(3, 'Advanced SQL Queries.pdf', 'uploads/advanced-sql.pdf', '760 KB', 'PDF', 'Semester 2', 2, CURRENT_TIMESTAMP - INTERVAL 14 DAY),
(2, 'Lecture Notes - JavaScript.pdf', 'uploads/javascript-notes.pdf', '1.2 MB', 'PDF', 'Semester 2', 2, CURRENT_TIMESTAMP - INTERVAL 18 DAY),
(3, 'Database Normalization Video.mp4', 'uploads/normalization-video.mp4', '48 MB', 'Video', 'Semester 2', 2, CURRENT_TIMESTAMP - INTERVAL 20 DAY);

INSERT INTO past_papers (module_id, academic_year, study_year, semester, exam_type, file_path) VALUES
(3, '2025/26', '2nd Year', 'Semester 2', 'UE', 'uploads/database-ue.pdf'),
(3, '2025/26', '2nd Year', 'Semester 2', 'Supplementary', 'uploads/database-supp.pdf'),
(2, '2025/26', '2nd Year', 'Semester 2', 'Test 1', 'uploads/web-test-1.pdf'),
(2, '2025/26', '2nd Year', 'Semester 1', 'Supplementary', 'uploads/web-supp.pdf'),
(2, '2024/25', '2nd Year', 'Semester 2', 'Special Exam', 'uploads/web-special.pdf'),
(1, '2025/26', '1st Year', 'Semester 2', 'UE', 'uploads/programming-ue.pdf'),
(1, '2024/25', '1st Year', 'Semester 1', 'UE', 'uploads/programming-ue-2024.pdf');

INSERT INTO results (user_id, module_id, semester, ca_score, ue_score, total, grade, status) VALUES
(1, 1, 'Semester 1', 47, 32, 79, 'A', 'Pass'),
(1, 2, 'Semester 2', 52, 35, 87, 'A', 'Pass'),
(1, 3, 'Semester 2', 45, 30, 75, 'B+', 'Pass'),
(1, 4, 'Semester 1', 49, 34, 83, 'A', 'Pass');

INSERT INTO timetable (module_id, day, time_slot, lecturer, room, class_group) VALUES
(1, 'Monday', '08:00 - 10:00', 'Mr. Ali', 'Lab 2', 'OD23IT'),
(3, 'Tuesday', '10:00 - 12:00', 'Dr. Mussa', 'Room B4', 'OD23IT'),
(2, 'Wednesday', '13:00 - 15:00', 'Mr. John', 'Lab 1', 'OD23IT'),
(4, 'Friday', '09:00 - 11:00', 'Dr. Neema', 'Room A2', 'OD23IT');

INSERT INTO announcements (title, body, author, class_group, date_posted) VALUES
('Semester 2 timetable updated', 'The Web Development practical session has moved to Wednesday afternoon in Lab 1.', 'Academic Office', 'OD23IT', '2026-05-20'),
('Database Systems tutorial', 'A new SQL tutorial sheet is available in Study Materials.', 'Dr. Mussa', 'OD23IT', '2026-05-18'),
('Past papers uploaded', 'New UE and supplementary past papers have been added for revision.', 'Class Representative', 'OD23IT', '2026-05-16');

INSERT INTO communication_channels (class_group, title, created_by) VALUES
('OD23IT', 'OD23IT Academic Updates', 3);
