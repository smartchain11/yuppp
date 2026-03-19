-- Database Setup for Activity 6
CREATE DATABASE IF NOT EXISTS contact_app;
USE contact_app;

-- Ensure the contacts table exists
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    file_attachment VARCHAR(255) DEFAULT NULL,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert Sample Data for Activity 6 Testing
INSERT INTO contacts (name, email, subject, message) VALUES 
('John Doe', 'john@example.com', 'Hello', 'This is a test message.'),
('Jane Smith', 'jane@example.com', 'Inquiry', 'I would like to know more about your services.'),
('Necry Talkie', 'necry@example.com', 'Feedback', 'Great dashboard project!');
