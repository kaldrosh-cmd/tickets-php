CREATE DATABASE tickets_app;
USE tickets_app;

CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE
);

CREATE TABLE tickets (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    priority ENUM('low', 'medium', 'high') NOT NULL,
    status ENUM('open', 'in progress', 'closed') NOT NULL DEFAULT 'open',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT   
);

INSERT INTO users (name, email) VALUES ('Maciej', 'Maciej@example.com');
INSERT INTO users (name, email) VALUES ('Mario', 'Mario@example.com');
INSERT INTO tickets (user_id, title, description, priority, status) VALUES (1, 'Example Title 1', 'Example Description 1', 'low', 'open');
INSERT INTO tickets (user_id, title, description, priority, status) VALUES (1, 'Example Title 1-2', 'Example Description 1-2', 'high', 'open');
INSERT INTO tickets (user_id, title, description, priority, status) VALUES (2, 'Example Title 2', 'Example Description 2', 'medium', 'open');