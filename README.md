# Attendance API (CodeIgniter 3)

Sistem backend untuk aplikasi absensi karyawan, dibangun dengan **CodeIgniter 3 (CI3)**.
Menyediakan REST API untuk mengelola **departemen**, **pegawai**, dan **absensi (clock-in / clock-out)**.

## 1. Persiapan Lingkungan

### Prasyarat

* PHP 7.4 – 8.2
* MySQL 5.7 / 8.0
* Apache / Nginx (mod\_rewrite aktif)
* Composer (opsional untuk dependency tambahan)

### Instalasi

1. Clone repository:

   ```bash
   git clone https://your-repo-url/attendance-backend.git
   cd attendance-backend
   ```

2. Konfigurasi environment:

   * **application/config/config.php**

     ```php
     $config['base_url'] = 'http://backend.tld:5000/';
     date_default_timezone_set('Asia/Jakarta');

     $config['csrf_protection'] = TRUE;
     $config['csrf_exclude_uris'] = array('api/*');
     $config['enable_query_strings'] = FALSE;
     ```
   * **application/config/database.php**

     ```php
     $db['default'] = array(
       'hostname' => '127.0.0.1',
       'username' => 'root',
       'password' => '',
       'database' => 'attendance_db',
       'dbdriver' => 'mysqli',
       'char_set' => 'utf8mb4',
       'dbcollat' => 'utf8mb4_unicode_ci',
       'pconnect' => FALSE,
       'db_debug' => (ENVIRONMENT !== 'production'),
     );
     ```
   * **application/config/autoload.php**

     ```php
     $autoload['libraries'] = array('database','form_validation');
     $autoload['helper']   = array('url','security');
     ```

3. Aktifkan rewrite rules di `.htaccess`:

   ```apache
   RewriteEngine On
   RewriteBase /
   RewriteCond %{REQUEST_FILENAME} !-f
   RewriteCond %{REQUEST_FILENAME} !-d
   RewriteRule ^(.*)$ index.php/$1 [L]
   ```

---

## 2. Database Schema

Buat database `attendance_db`, lalu jalankan script SQL berikut:

```sql
CREATE DATABASE IF NOT EXISTS attendance_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE attendance_db;

-- Departement
CREATE TABLE departement (
  id INT AUTO_INCREMENT PRIMARY KEY,
  departement_name VARCHAR(255) NOT NULL,
  max_clock_in_time TIME NOT NULL,
  max_clock_out_time TIME NOT NULL,
  UNIQUE KEY uq_dept_name (departement_name)
);

-- Employee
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
);

-- Attendance
CREATE TABLE attendance (
  id INT AUTO_INCREMENT PRIMARY KEY,
  employee_id VARCHAR(50) NOT NULL,
  attendance_id VARCHAR(100) NOT NULL,
  clock_in TIMESTAMP NULL,
  clock_out TIMESTAMP NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_attendance_id (attendance_id),
  KEY idx_att_emp (employee_id),
  CONSTRAINT fk_att_emp FOREIGN KEY (employee_id)
    REFERENCES employee(employee_id) ON UPDATE CASCADE ON DELETE RESTRICT
);

-- Attendance History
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
);

-- Seed data
INSERT INTO departement (departement_name, max_clock_in_time, max_clock_out_time) VALUES
('Engineering', '09:00:00', '17:00:00'),
('HR', '09:00:00', '17:00:00');

INSERT INTO employee (employee_id, departement_id, name, address) VALUES
('EMP-001', 1, 'Alice', 'Jl. Mawar No. 1'),
('EMP-002', 2, 'Bob', 'Jl. Melati No. 2');
```

---

## 3. Endpoint API

### Base URL

```
http://backend.tld:5000/index.php/api
```

### 3.1 Departments

* **GET** `/departments` → list departemen
* **POST** `/departments` → tambah departemen
* **GET** `/departments/{id}` → detail departemen
* **PUT** `/departments/{id}` → update departemen
* **DELETE** `/departments/{id}` → hapus departemen

Contoh request (POST):

```http
POST /api/departments
Content-Type: application/json

{
  "departement_name": "Finance",
  "max_clock_in_time": "09:00:00",
  "max_clock_out_time": "17:00:00"
}
```

---

### 3.2 Employees

* **GET** `/employees` → list karyawan
* **POST** `/employees` → tambah karyawan
* **GET** `/employees/{id}` → detail karyawan
* **PUT** `/employees/{id}` → update karyawan
* **DELETE** `/employees/{id}` → hapus karyawan

Contoh request (POST):

```http
POST /api/employees
Content-Type: application/json

{
  "employee_id": "EMP-003",
  "departement_id": 1,
  "name": "Charlie",
  "address": "Jl. Kenanga"
}
```

---

### 3.3 Attendances

* **POST** `/attendances/clock-in`
* **PUT** `/attendances/clock-out`
* **GET** `/attendances/logs?date=YYYY-MM-DD`
* **GET** `/attendances/logs?date_from=YYYY-MM-DD&date_to=YYYY-MM-DD&departement_id={id}`

Contoh request (Clock In):

```http
POST /api/attendances/clock-in
Content-Type: application/json

{
  "employee_id": "EMP-003"
}
```

Contoh request (Clock Out):

```http
PUT /api/attendances/clock-out
Content-Type: application/json

{
  "employee_id": "EMP-003",
  "attendance_id": "ATT-20250816103000-abcdef"
}
```

---

## 4. Status & Validasi

* **Clock In** → tidak bisa lebih dari satu kali dalam sehari untuk pegawai yang sama.
* **Clock Out** → hanya bisa dilakukan jika Clock In sudah ada dan belum ditutup.
* **Logs** → status otomatis dihitung:

  * `status_in`: On time / Late
  * `status_out`: Open / Early / On time

---

## 5. Development & Debugging

* Aktifkan mode development di `index.php`:

  ```php
  define('ENVIRONMENT', 'development');
  ```
* Cek error di `application/logs/`.
* Gunakan `curl` atau `REST Client` (VS Code / Postman) untuk testing endpoint.

---

## Lisensi

Proyek ini dilisensikan di bawah [MIT License](./LICENSE)  
Copyright (c) 2025 **Rico Zuriansyah**
