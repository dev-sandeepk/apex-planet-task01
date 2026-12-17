
-- Create database
CREATE DATABASE portfolio_db;

-- Select database
USE portfolio_db;

-- Create contact table
CREATE TABLE contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample record
INSERT INTO contacts (name, email, message)
VALUES (
    'Sample User',
    'sample@example.com',
    'This is a sample message.'
);

-- Read records
SELECT * FROM contacts;

-- Update record
UPDATE contacts
SET message = 'Updated sample message'
WHERE id = 1;

-- Delete record
DELETE FROM contacts
WHERE id = 1;
