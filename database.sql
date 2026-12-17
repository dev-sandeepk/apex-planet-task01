
CREATE DATABASE portfolio_db;

USE portfolio_db;

CREATE TABLE contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO contacts (name, email, subject, message)
VALUES
('Demo User', 'demo@example.com', 'Project',
 'I would like to discuss a web development project.');

SELECT * FROM contacts;

UPDATE contacts
SET subject = 'Internship'
WHERE id = 1;

DELETE FROM contacts
WHERE id = 1;
