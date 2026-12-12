-- Import file ini lewat phpMyAdmin atau: mysql -u root -p < database.sql
CREATE DATABASE IF NOT EXISTS true_east
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE true_east;

CREATE TABLE IF NOT EXISTS submissions (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(80)  NOT NULL,
  created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS answers (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  submission_id INT UNSIGNED NOT NULL,
  question_no   TINYINT UNSIGNED NOT NULL,
  answer_key    CHAR(1)      NULL,          -- huruf pilihan (a-d), khusus pilihan ganda
  answer_text   VARCHAR(400) NOT NULL,      -- teks jawaban yang terbaca
  is_correct    TINYINT(1)   NULL,          -- NULL untuk isian singkat
  UNIQUE KEY uq_sub_q (submission_id, question_no),
  CONSTRAINT fk_answers_sub FOREIGN KEY (submission_id)
    REFERENCES submissions (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Contoh melihat hasil:
-- SELECT s.id, s.name, s.created_at, a.question_no, a.answer_text, a.is_correct
-- FROM submissions s JOIN answers a ON a.submission_id = s.id
-- ORDER BY s.id DESC, a.question_no;
