CREATE DATABASE IF NOT EXISTS expense_tracker;
USE expense_tracker;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    monthly_budget DECIMAL(10,2) NOT NULL DEFAULT 0
);

CREATE TABLE expenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(100) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    category VARCHAR(30) NOT NULL,
    expense_date DATE NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Demo account: username demo, password demo1234
INSERT INTO users (username, password, monthly_budget)
VALUES ('demo', '$2y$10$JY/VNv0vRqyhC8yTsHE5TuT4jeU0XX3jsupd6fBp2fMw.MDZE4bFm', 3000);
