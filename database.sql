CREATE DATABASE IF NOT EXISTS disiplina_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE disiplina_db;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('discipline_officer','adviser') NOT NULL,
  advisory_class VARCHAR(80) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_no VARCHAR(40) NOT NULL UNIQUE,
  first_name VARCHAR(80) NOT NULL,
  last_name VARCHAR(80) NOT NULL,
  email VARCHAR(150) DEFAULT NULL,
  grade_level VARCHAR(30) NOT NULL,
  section VARCHAR(80) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS offenses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  level ENUM('minor','major') NOT NULL,
  description TEXT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS incidents (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  offense_id INT NOT NULL,
  incident_date DATE NOT NULL,
  details TEXT DEFAULT NULL,
  occurrence_count INT NOT NULL DEFAULT 1,
  suggested_sanction ENUM('warning','community service','suspension') NOT NULL,
  status ENUM('Pending','Resolved') NOT NULL DEFAULT 'Pending',
  recorded_by INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_incident_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE RESTRICT,
  CONSTRAINT fk_incident_offense FOREIGN KEY (offense_id) REFERENCES offenses(id) ON DELETE RESTRICT,
  CONSTRAINT fk_incident_user FOREIGN KEY (recorded_by) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Demo accounts use password: password
-- Hash generated with PHP password_hash('password', PASSWORD_DEFAULT)
INSERT INTO users (id,name,email,password_hash,role,advisory_class) VALUES
(1,'Discipline Officer','officer@disiplina.test','$2y$12$XXY6DE7eIcADjfbnOOAODOZEjfRjWnYtUxFGbW/VEicXOLOZdORei','discipline_officer',NULL),
(2,'Adviser Demo','adviser@disiplina.test','$2y$12$XXY6DE7eIcADjfbnOOAODOZEjfRjWnYtUxFGbW/VEicXOLOZdORei','adviser','BSIT-3E')
ON DUPLICATE KEY UPDATE email=VALUES(email);

INSERT INTO students (student_no,first_name,last_name,email,grade_level,section) VALUES
('2026-0001','Alex','Reyes','alex.reyes@example.test','College','BSIT-3E'),
('2026-0002','Jamie','Santos','jamie.santos@example.test','College','BSIT-3E'),
('2026-0003','Taylor','Cruz','taylor.cruz@example.test','College','BSIT-2A'),
('2026-0004','Morgan','Garcia','morgan.garcia@example.test','College','BSIT-3E')
ON DUPLICATE KEY UPDATE student_no=VALUES(student_no);

INSERT INTO offenses (title,level,description) VALUES
('Tardiness','minor','Arriving late to class or an official activity.'),
('Improper uniform','minor','Failure to follow the prescribed uniform policy.'),
('Disrespectful conduct','major','Conduct that shows serious disrespect toward others.'),
('Bullying','major','Repeated harmful or intimidating behavior.')
ON DUPLICATE KEY UPDATE title=VALUES(title);

INSERT INTO incidents (student_id,offense_id,incident_date,details,occurrence_count,suggested_sanction,status,recorded_by)
SELECT s.id,o.id,'2026-11-20','Demo record for dashboard preview',1,'warning','Resolved',1
FROM students s JOIN offenses o ON o.title='Tardiness'
WHERE s.student_no='2026-0001'
AND NOT EXISTS (SELECT 1 FROM incidents i WHERE i.details='Demo record for dashboard preview');
