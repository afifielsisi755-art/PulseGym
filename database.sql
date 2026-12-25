-- ============================================================
--  PulseGym — gym management system
--  Import this file in phpMyAdmin. It creates the database
--  `pulsegym_db`, all six tables and the demo data by itself.
--  Demo password for every account: 123456
-- ============================================================

-- الاتصال يقرأ الملف كـ UTF-8 حتى لو سيرفر MySQL إعداده الافتراضي latin1
SET NAMES utf8mb4;

DROP DATABASE IF EXISTS pulsegym_db;
CREATE DATABASE pulsegym_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pulsegym_db;

-- ---------- people ----------
CREATE TABLE users (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(80)  NOT NULL,
  email         VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('Member','Trainer','Manager') NOT NULL DEFAULT 'Member',
  phone         VARCHAR(20)  DEFAULT NULL,
  gender        ENUM('Female','Male') DEFAULT NULL,
  active        TINYINT(1)   NOT NULL DEFAULT 1,
  created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------- membership plans ----------
CREATE TABLE plans (
  id               INT AUTO_INCREMENT PRIMARY KEY,
  name             VARCHAR(60)   NOT NULL,
  price            DECIMAL(8,2)  NOT NULL,
  duration_days    INT           NOT NULL,
  sessions_included INT          NOT NULL DEFAULT 0,
  description      VARCHAR(255)  NOT NULL DEFAULT '',
  active           TINYINT(1)    NOT NULL DEFAULT 1
) ENGINE=InnoDB;

-- ---------- what a member bought ----------
CREATE TABLE memberships (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  member_id  INT  NOT NULL,
  plan_id    INT  NOT NULL,
  starts_on  DATE NOT NULL,
  ends_on    DATE NOT NULL,
  status     ENUM('Active','Expired','Cancelled') NOT NULL DEFAULT 'Active',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_mem_member FOREIGN KEY (member_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_mem_plan   FOREIGN KEY (plan_id)   REFERENCES plans(id)
) ENGINE=InnoDB;

-- ---------- extra trainer details ----------
CREATE TABLE trainer_profiles (
  user_id     INT PRIMARY KEY,
  specialty   VARCHAR(60)  NOT NULL,
  bio         VARCHAR(255) NOT NULL DEFAULT '',
  session_fee DECIMAL(8,2) NOT NULL DEFAULT 0,
  CONSTRAINT fk_tp_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- one booking = one row ----------
CREATE TABLE sessions (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  member_id    INT      NOT NULL,
  trainer_id   INT      NOT NULL,
  starts_at    DATETIME NOT NULL,
  duration_min INT      NOT NULL DEFAULT 60,
  status       ENUM('Booked','Completed','Cancelled') NOT NULL DEFAULT 'Booked',
  notes        VARCHAR(255) NOT NULL DEFAULT '',
  created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_ses_member  FOREIGN KEY (member_id)  REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_ses_trainer FOREIGN KEY (trainer_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_ses_trainer_slot (trainer_id, starts_at),
  INDEX idx_ses_member (member_id, starts_at)
) ENGINE=InnoDB;

-- ---------- money ----------
CREATE TABLE payments (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  member_id    INT          NOT NULL,
  kind         ENUM('Membership','Session') NOT NULL,
  reference_id INT          NOT NULL,
  invoice_no   VARCHAR(20)  NOT NULL UNIQUE,
  amount       DECIMAL(8,2) NOT NULL,
  method       ENUM('Card','Cash','Wallet') NOT NULL DEFAULT 'Card',
  status       ENUM('Paid','Failed') NOT NULL DEFAULT 'Paid',
  paid_at      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_pay_member FOREIGN KEY (member_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
--  Demo data
-- ============================================================

-- Password for all eight accounts: 123456
INSERT INTO users (name, email, password_hash, role, phone, gender, created_at) VALUES
('Jordan Blake',   'manager@gym.com', '$2y$12$cfdElr3AkeWhGSGKgTL1oOt.QWu0WBbvPov0Pzh9f2zdbK6pTO4ua', 'Manager', '01001234567', 'Male',   DATE_SUB(NOW(), INTERVAL 400 DAY)),
('Alex Morgan',    'trainer@gym.com', '$2y$12$xau7MAyxHQ0hdHDvsUAPwuqn4gZJRNU3/axTxvgGpGLu3oQU8qogu', 'Trainer', '01012345678', 'Male',   DATE_SUB(NOW(), INTERVAL 380 DAY)),
('Taylor Reed',     'rana@gym.com',    '$2y$12$GwIjULVH7XHAbr8IiQklLO5kXY9RgwCJAuem0PcyCa/jtfWAtIywi', 'Trainer', '01022345678', 'Female', DATE_SUB(NOW(), INTERVAL 300 DAY)),
('Chris Parker',   'hassan@gym.com',  '$2y$12$4xr.XXCELLzvjNsxkHECmOALp.OUZgwL8KDRHlTF35sZl0oM9/97y', 'Trainer', '01032345678', 'Male',   DATE_SUB(NOW(), INTERVAL 200 DAY)),
('Mariam Sayed',     'member@gym.com',  '$2y$12$diQfybGpzSm7IAOUIOmiDeIZVRH.GwBz8U0PAoy.oOke1x4JxoVTG', 'Member',  '01032826307', 'Female', DATE_SUB(NOW(), INTERVAL 120 DAY)),
('Sarah Collins',    'sara@gym.com',    '$2y$12$/S/JEYBnzntKI4NBQK8bqO60waKRSgTm0mywjbbyCg6EIKhGZggTy', 'Member',  '01042345678', 'Female', DATE_SUB(NOW(), INTERVAL 90 DAY)),
('Omar Hassan',     'omar@gym.com',    '$2y$12$DlLQFpdawaB2xQYOQcBDeONzd4LchI088xfPXN.bWAg7vRLedPc1C', 'Member',  '01052345678', 'Male',   DATE_SUB(NOW(), INTERVAL 60 DAY)),
('Nour Adel',      'nour@gym.com',    '$2y$12$jOaWaFadCfoksVEajqr8fOv0sb1hR0xJfMR/MrXu70pLa3.nWisBK', 'Member',  '01062345678', 'Female', DATE_SUB(NOW(), INTERVAL 5 DAY));

INSERT INTO plans (name, price, duration_days, sessions_included, description, active) VALUES
('Starter Plan',  350.00,  30,  0, 'Full gym access, locker, and a complimentary trainer orientation.', 1),
('Consistency Plan',    850.00,  90,  4, 'Three months of training, 4 personal training sessions, and monthly body measurements.', 1),
('All-Access Plan',  1500.00, 180, 12, 'Six months, 12 personal training sessions, a nutrition plan, and priority booking.', 1);

INSERT INTO trainer_profiles (user_id, specialty, bio, session_fee) VALUES
(2, 'Strength & Conditioning', 'Strength coach with 8 years of experience, building progressive training programs.', 150.00),
(3, 'Mobility & Pilates',   'Posture improvement, Pilates, and mobility for people who spend long hours at a desk.', 180.00),
(4, 'Boxing & Cardio',  'Boxing fitness, pad work, and fast-paced circuit training.', 160.00);

INSERT INTO memberships (member_id, plan_id, starts_on, ends_on, status, created_at) VALUES
(5, 3, DATE_SUB(CURDATE(), INTERVAL 20 DAY), DATE_ADD(CURDATE(), INTERVAL 160 DAY), 'Active',  DATE_SUB(NOW(), INTERVAL 20 DAY)),
(6, 2, DATE_SUB(CURDATE(), INTERVAL 40 DAY), DATE_ADD(CURDATE(), INTERVAL 50 DAY),  'Active',  DATE_SUB(NOW(), INTERVAL 40 DAY)),
(7, 1, DATE_SUB(CURDATE(), INTERVAL 45 DAY), DATE_SUB(CURDATE(), INTERVAL 15 DAY),  'Expired', DATE_SUB(NOW(), INTERVAL 45 DAY)),
(8, 2, DATE_SUB(CURDATE(), INTERVAL 5 DAY),  DATE_ADD(CURDATE(), INTERVAL 85 DAY),  'Active',  DATE_SUB(NOW(), INTERVAL 5 DAY));

INSERT INTO sessions (member_id, trainer_id, starts_at, duration_min, status, notes) VALUES
(5, 2, TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 6 DAY), '10:00:00'), 60, 'Completed', 'Refined squat technique and completed 3×5 at 60 kg.'),
(5, 3, TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 2 DAY), '18:00:00'), 45, 'Completed', 'Hip mobility work; the left side is still tight.'),
(5, 2, TIMESTAMP(DATE_ADD(CURDATE(), INTERVAL 2 DAY), '10:00:00'), 60, 'Booked',    ''),
(5, 4, TIMESTAMP(DATE_ADD(CURDATE(), INTERVAL 5 DAY), '17:00:00'), 45, 'Booked',    ''),
(6, 3, TIMESTAMP(DATE_ADD(CURDATE(), INTERVAL 1 DAY), '09:00:00'), 45, 'Booked',    ''),
(6, 2, TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 9 DAY), '11:00:00'), 60, 'Completed', 'Worked on deadlift fundamentals and belt technique.'),
(8, 4, TIMESTAMP(DATE_ADD(CURDATE(), INTERVAL 3 DAY), '19:00:00'), 45, 'Booked',    ''),
(8, 4, TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 4 DAY), '19:00:00'), 45, 'Completed', 'First boxing session, focused on footwork.'),
(7, 2, TIMESTAMP(DATE_SUB(CURDATE(), INTERVAL 30 DAY), '16:00:00'), 60, 'Completed', 'Intro session before the membership expires.');

INSERT INTO payments (member_id, kind, reference_id, invoice_no, amount, method, status, paid_at) VALUES
(5, 'Membership', 1, 'PG-1001', 1500.00, 'Card', 'Paid',   DATE_SUB(NOW(), INTERVAL 20 DAY)),
(6, 'Membership', 2, 'PG-1002',  850.00, 'Card', 'Paid',   DATE_SUB(NOW(), INTERVAL 40 DAY)),
(7, 'Membership', 3, 'PG-1003',  350.00, 'Cash', 'Paid',   DATE_SUB(NOW(), INTERVAL 45 DAY)),
(7, 'Membership', 4, 'PG-1004', 1500.00, 'Card', 'Failed', DATE_SUB(NOW(), INTERVAL 44 DAY)),
(8, 'Membership', 5, 'PG-1005',  850.00, 'Wallet', 'Paid', DATE_SUB(NOW(), INTERVAL 5 DAY)),
(5, 'Session',    1, 'PG-1006',  150.00, 'Card', 'Paid',   DATE_SUB(NOW(), INTERVAL 6 DAY)),
(6, 'Session',    6, 'PG-1007',  150.00, 'Cash', 'Paid',   DATE_SUB(NOW(), INTERVAL 9 DAY)),
(8, 'Session',    8, 'PG-1008',  160.00, 'Wallet', 'Paid', DATE_SUB(NOW(), INTERVAL 4 DAY));
