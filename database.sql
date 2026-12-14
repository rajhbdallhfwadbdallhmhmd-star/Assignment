-- قاعدة البيانات الخاصة بتطبيق سجل الطلاب
CREATE DATABASE IF NOT EXISTS it_lab4_registry
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE it_lab4_registry;

CREATE TABLE IF NOT EXISTS learners (
    learner_id INT AUTO_INCREMENT PRIMARY KEY,
    learner_name VARCHAR(100) NOT NULL,
    learner_age INT NOT NULL,
    learner_status TINYINT(1) NOT NULL DEFAULT 1,
    learner_grade DECIMAL(5,2) NOT NULL
);

-- بيانات أولية للتجربة
INSERT INTO learners (learner_name, learner_age, learner_status, learner_grade)
VALUES
('سامي عبدالله', 20, 1, 92.50),
('مريم علي', 17, 1, 86.00),
('فهد حسن', 22, 0, 48.00);
