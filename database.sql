CREATE DATABASE task_manager;

USE task_manager;

CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    priority ENUM('Baja','Media','Alta') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
