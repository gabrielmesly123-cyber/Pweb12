CREATE DATABASE IF NOT EXISTS course_management
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE course_management;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS member_cards, notifications, material_accesses, materials, grades, attendance,
  payments, enrollments, registrations, students, teachers, classes, users, branches, roles, announcements;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE roles (
  role_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  role_name VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE branches (
  branch_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  branch_name VARCHAR(100) NOT NULL,
  address TEXT,
  phone VARCHAR(20),
  email VARCHAR(100),
  status ENUM('Aktif','Nonaktif') DEFAULT 'Aktif',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE users (
  user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role_id INT UNSIGNED NOT NULL,
  branch_id INT UNSIGNED NULL,
  status ENUM('Aktif','Nonaktif') DEFAULT 'Aktif',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (role_id) REFERENCES roles(role_id),
  FOREIGN KEY (branch_id) REFERENCES branches(branch_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE students (
  student_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NULL UNIQUE,
  name VARCHAR(100) NOT NULL,
  nisn VARCHAR(30) NULL,
  birth_date DATE NULL,
  address TEXT,
  phone VARCHAR(20),
  email VARCHAR(100),
  branch_id INT UNSIGNED NULL,
  class_id INT UNSIGNED NULL,
  photo VARCHAR(255),
  payment_proof VARCHAR(255),
  registration_date DATETIME DEFAULT CURRENT_TIMESTAMP,
  status ENUM('Menunggu','Diterima','Ditolak') DEFAULT 'Menunggu',
  notes TEXT,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL,
  FOREIGN KEY (branch_id) REFERENCES branches(branch_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE teachers (
  teacher_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL UNIQUE,
  specialization VARCHAR(100),
  experience_years SMALLINT UNSIGNED DEFAULT 0,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE classes (
  class_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  class_name VARCHAR(100) NOT NULL,
  branch_id INT UNSIGNED NOT NULL,
  teacher_id INT UNSIGNED NULL,
  schedule_day VARCHAR(30),
  schedule_time TIME NULL,
  start_date DATE NULL,
  end_date DATE NULL,
  status ENUM('Aktif','Selesai','Nonaktif') DEFAULT 'Aktif',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (branch_id) REFERENCES branches(branch_id) ON DELETE CASCADE,
  FOREIGN KEY (teacher_id) REFERENCES teachers(teacher_id) ON DELETE SET NULL
) ENGINE=InnoDB;

ALTER TABLE students
  ADD CONSTRAINT fk_students_class FOREIGN KEY (class_id) REFERENCES classes(class_id) ON DELETE SET NULL;

CREATE TABLE enrollments (
  enrollment_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  student_id INT UNSIGNED NOT NULL,
  class_id INT UNSIGNED NOT NULL,
  enrollment_date DATE DEFAULT (CURRENT_DATE),
  status ENUM('Aktif','Selesai','Dihapus') DEFAULT 'Aktif',
  UNIQUE KEY uq_enrollment (student_id,class_id),
  FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
  FOREIGN KEY (class_id) REFERENCES classes(class_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE attendance (
  attendance_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  class_id INT UNSIGNED NOT NULL,
  student_id INT UNSIGNED NOT NULL,
  attendance_date DATE NOT NULL,
  status ENUM('Hadir','Izin','Alfa') NOT NULL,
  recorded_by INT UNSIGNED NULL,
  recorded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_attendance (class_id,student_id,attendance_date),
  FOREIGN KEY (class_id) REFERENCES classes(class_id) ON DELETE CASCADE,
  FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
  FOREIGN KEY (recorded_by) REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE grades (
  grade_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  class_id INT UNSIGNED NOT NULL,
  student_id INT UNSIGNED NOT NULL,
  assignment_score DECIMAL(5,2) DEFAULT 0,
  quiz_score DECIMAL(5,2) DEFAULT 0,
  exam_score DECIMAL(5,2) DEFAULT 0,
  final_score DECIMAL(5,2) DEFAULT 0,
  remark TEXT,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_grade (class_id,student_id),
  FOREIGN KEY (class_id) REFERENCES classes(class_id) ON DELETE CASCADE,
  FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE payments (
  payment_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  student_id INT UNSIGNED NOT NULL,
  class_id INT UNSIGNED NULL,
  amount DECIMAL(12,2) NOT NULL,
  payment_date DATE DEFAULT (CURRENT_DATE),
  proof_file VARCHAR(255),
  status ENUM('Menunggu','Diterima','Ditolak') DEFAULT 'Menunggu',
  verified_by INT UNSIGNED NULL,
  verified_at DATETIME NULL,
  notes TEXT,
  FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
  FOREIGN KEY (class_id) REFERENCES classes(class_id) ON DELETE SET NULL,
  FOREIGN KEY (verified_by) REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE materials (
  material_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  class_id INT UNSIGNED NOT NULL,
  title VARCHAR(150) NOT NULL,
  description TEXT,
  file_path VARCHAR(255) NOT NULL,
  category VARCHAR(50) DEFAULT 'Umum',
  uploaded_by INT UNSIGNED NULL,
  upload_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (class_id) REFERENCES classes(class_id) ON DELETE CASCADE,
  FOREIGN KEY (uploaded_by) REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE announcements (
  announcement_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  content TEXT NOT NULL,
  target_role ENUM('Semua','Siswa','Pengajar','Admin Cabang','Keuangan') DEFAULT 'Semua',
  created_by INT UNSIGNED NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (created_by) REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE member_cards (
  card_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  student_id INT UNSIGNED NOT NULL UNIQUE,
  card_number VARCHAR(50) NOT NULL UNIQUE,
  issue_date DATE NOT NULL,
  qr_code VARCHAR(255),
  pdf_card VARCHAR(255),
  FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE notifications (
  notification_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NULL,
  title VARCHAR(150),
  message TEXT,
  is_read BOOLEAN DEFAULT FALSE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE material_accesses (
  access_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  material_id INT UNSIGNED NOT NULL,
  student_id INT UNSIGNED NOT NULL,
  accessed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (material_id) REFERENCES materials(material_id) ON DELETE CASCADE,
  FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO roles (role_name) VALUES
  ('Admin Pusat'),('Admin Cabang'),('Pengajar'),('Siswa'),('Keuangan');

INSERT INTO branches (branch_name,address,phone,email) VALUES
  ('Cabang Pusat','Jl. Pendidikan No. 1','021-5551001','pusat@bimbingku.id'),
  ('Cabang Surabaya','Jl. Raya Surabaya No. 88','031-5551002','surabaya@bimbingku.id');

INSERT INTO users (name,email,password,role_id,branch_id,status) VALUES
  ('Administrator Pusat','admin@bimbingku.id','$2y$10$cRTp93yFPrSxUrjlwVl3MOi3bJ2cE6YYXtVqs/4IXwXW5FRNcbZuK',1,NULL,'Aktif'),
  ('Admin Cabang Pusat','cabang@bimbingku.id','$2y$10$OlJkqKJGh4Rzb8gw.l1OCu.3N4n0GP3WD6.h0oMSJj34jUviTlqtC',2,1,'Aktif'),
  ('Dewi Pengajar','guru@bimbingku.id','$2y$10$bZ.WgEUklkr0dh0DsmP/o.kCMh1G1gulLr7pspA/kOFhQ2XEQtmIS',3,1,'Aktif'),
  ('Siswa Demo','siswa@bimbingku.id','$2y$10$Jm7fSD4ubHBFrYgnpmQkaeuvORtR43I9tCTLBT1MVjK30HaMpOlA2',4,1,'Aktif'),
  ('Petugas Keuangan','keuangan@bimbingku.id','$2y$10$idk13qA/3ODLh4KnTwRq7edi6n.GFz0mCZhE1.gffqCrbNU6ESSem',5,1,'Aktif');

INSERT INTO teachers (user_id,specialization,experience_years) VALUES (3,'Matematika',5);

INSERT INTO classes (class_name,branch_id,teacher_id,schedule_day,schedule_time,status)
VALUES ('Matematika Dasar',1,1,'Senin','16:00:00','Aktif');

INSERT INTO students (user_id,name,birth_date,address,phone,email,branch_id,class_id,status)
VALUES (4,'Siswa Demo','2010-05-12','Jl. Contoh No. 10','081234567890','siswa@bimbingku.id',1,1,'Diterima');

INSERT INTO enrollments (student_id,class_id,status) VALUES (1,1,'Aktif');
INSERT INTO member_cards (student_id,card_number,issue_date)
VALUES (1,'BK-2026-0001','2026-01-01');

INSERT INTO announcements (title,content,target_role,created_by)
VALUES ('Selamat Datang di BIMBINGKU','Gunakan aplikasi untuk mengikuti kelas, materi, presensi, dan nilai.','Semua',1);
