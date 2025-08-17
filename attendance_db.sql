-- =======================
-- Database & Tables
-- =======================
CREATE DATABASE IF NOT EXISTS attendance_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE attendance_db;

DROP TABLE IF EXISTS attendance_history, attendance, employee, departement;

CREATE TABLE departement (
  id INT AUTO_INCREMENT PRIMARY KEY,
  departement_name VARCHAR(255) NOT NULL,
  max_clock_in_time TIME NOT NULL,
  max_clock_out_time TIME NOT NULL,
  UNIQUE KEY uq_dept_name (departement_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE employee (
  id INT AUTO_INCREMENT PRIMARY KEY,
  employee_id VARCHAR(50) NOT NULL,
  departement_id INT NOT NULL,
  name VARCHAR(255) NOT NULL,
  address TEXT,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_employee_id (employee_id),
  KEY idx_emp_dept (departement_id),
  CONSTRAINT fk_emp_dept FOREIGN KEY (departement_id)
    REFERENCES departement(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE attendance (
  id INT AUTO_INCREMENT PRIMARY KEY,
  employee_id VARCHAR(50) NOT NULL,
  attendance_id VARCHAR(100) NOT NULL,
  clock_in TIMESTAMP NULL DEFAULT NULL,
  clock_out TIMESTAMP NULL DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_attendance_id (attendance_id),
  KEY idx_att_emp (employee_id),
  CONSTRAINT fk_att_emp FOREIGN KEY (employee_id)
    REFERENCES employee(employee_id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE attendance_history (
  id INT AUTO_INCREMENT PRIMARY KEY,
  employee_id VARCHAR(50) NOT NULL,
  attendance_id VARCHAR(100) NOT NULL,
  date_attendance TIMESTAMP NOT NULL,
  attendance_type TINYINT(1) NOT NULL COMMENT '1=In,2=Out',
  description TEXT,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY idx_hist_emp (employee_id),
  KEY idx_hist_att (attendance_id),
  CONSTRAINT fk_hist_emp FOREIGN KEY (employee_id)
    REFERENCES employee(employee_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_hist_att FOREIGN KEY (attendance_id)
    REFERENCES attendance(attendance_id) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =======================
-- Seed Departements
-- =======================
INSERT INTO departement (departement_name, max_clock_in_time, max_clock_out_time) VALUES
('Engineering', '09:00:00', '17:00:00'),
('Human Resources', '09:00:00', '17:00:00'),
('Finance', '08:30:00', '16:30:00'),
('Marketing', '09:30:00', '17:30:00'),
('Sales', '09:00:00', '17:00:00'),
('IT Support', '08:00:00', '16:00:00'),
('Product Management', '09:00:00', '18:00:00'),
('Operations', '07:00:00', '15:00:00');

-- =======================
-- Generate 80 Employees
-- =======================
DELIMITER //
CREATE PROCEDURE seed_employees()
BEGIN
  DECLARE i INT DEFAULT 1;
  DECLARE dept_count INT DEFAULT 8;
  WHILE i <= 80 DO
    INSERT INTO employee (employee_id, departement_id, name, address)
    VALUES (
      CONCAT('EMP-', LPAD(i, 3, '0')),
      FLOOR(1 + RAND() * dept_count), -- random departement 1-8
      CONCAT('Employee ', i),
      CONCAT('Jl. Contoh No. ', i, ', Jakarta')
    );
    SET i = i + 1;
  END WHILE;
END //
DELIMITER ;

CALL seed_employees();
DROP PROCEDURE seed_employees;

-- =======================
-- Generate Random Attendance 30 Hari Terakhir
-- =======================
DELIMITER //
CREATE PROCEDURE seed_attendance()
BEGIN
  DECLARE emp_id VARCHAR(50);
  DECLARE done INT DEFAULT FALSE;
  DECLARE cur CURSOR FOR SELECT employee_id FROM employee;
  DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;

  OPEN cur;
  emp_loop: LOOP
    FETCH cur INTO emp_id;
    IF done THEN LEAVE emp_loop; END IF;

    -- Generate 30 hari
    SET @d := 0;
    WHILE @d < 30 DO
      SET @day := DATE_SUB(CURDATE(), INTERVAL @d DAY);

      -- Random jam masuk/keluar
      SET @in_time := TIMESTAMP(@day, SEC_TO_TIME(8*3600 + FLOOR(RAND()*720))); -- 08:00 - 20:00
      SET @out_time := TIMESTAMP(@day, SEC_TO_TIME(16*3600 + FLOOR(RAND()*720))); -- 16:00 - 04:00 next

      SET @att_id := CONCAT('ATT-', emp_id, '-', DATE_FORMAT(@day, '%Y%m%d'));

      INSERT INTO attendance (employee_id, attendance_id, clock_in, clock_out)
      VALUES (emp_id, @att_id, @in_time, @out_time);

      INSERT INTO attendance_history (employee_id, attendance_id, date_attendance, attendance_type, description)
      VALUES (emp_id, @att_id, @in_time, 1, 'Auto generated clock-in'),
             (emp_id, @att_id, @out_time, 2, 'Auto generated clock-out');

      SET @d = @d + 1;
    END WHILE;
  END LOOP;
  CLOSE cur;
END //
DELIMITER ;

CALL seed_attendance();
DROP PROCEDURE seed_attendance;
