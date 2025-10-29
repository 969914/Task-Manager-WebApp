-- Use the correct database
USE task_collab_app;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL
);

-- Create tasks table with description column added
CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT DEFAULT NULL,  -- ✅ Added for UI layout
    deadline DATE NOT NULL,
    priority ENUM('High', 'Medium', 'Low') NOT NULL,
    status VARCHAR(50) DEFAULT 'Pending',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert sample users
INSERT INTO users (name, email, password, role) VALUES
('Admin User', 'admin@example.com', '$2y$10$abcdefghijklmnopqrstuv', 'admin'),
('Regular User', 'user@example.com', '$2y$10$abcdefghijklmnopqrstuv', 'user');

-- Insert sample tasks
INSERT INTO tasks (user_id, title, description, deadline, priority, status) VALUES
(2, 'Sample Task 1', 'This is a high priority task for demo.', '2025-04-20', 'High', 'Pending'),
(2, 'Sample Task 2', 'Another sample with medium priority and completed status.', '2025-04-22', 'Medium', 'Completed');
