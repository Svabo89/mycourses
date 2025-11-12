-- EventSync Database Schema
-- Lab 3 - PDO Integration

DROP DATABASE IF EXISTS eventsync;
CREATE DATABASE eventsync;
USE eventsync;

-- Role table
CREATE TABLE role (
    role_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL UNIQUE
);

-- Venue table
CREATE TABLE venue (
    venue_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    capacity INT NOT NULL
);

-- Event table
CREATE TABLE event (
    event_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    start_date DATETIME NOT NULL,
    end_date DATETIME NOT NULL,
    allowed_number INT NOT NULL,
    venue_id INT NOT NULL,
    FOREIGN KEY (venue_id) REFERENCES venue(venue_id) ON DELETE CASCADE
);

-- Attendee table
CREATE TABLE attendee (
    attendee_id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role_id INT NOT NULL,
    FOREIGN KEY (role_id) REFERENCES role(role_id) ON DELETE CASCADE
);

-- Attendee_Event junction table
CREATE TABLE attendee_event (
    attendee_id INT NOT NULL,
    event_id INT NOT NULL,
    registration_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (attendee_id, event_id),
    FOREIGN KEY (attendee_id) REFERENCES attendee(attendee_id) ON DELETE CASCADE,
    FOREIGN KEY (event_id) REFERENCES event(event_id) ON DELETE CASCADE
);

-- Insert sample roles
INSERT INTO role (name) VALUES
('admin'),
('attendee'),
('guest');

-- Insert sample venues
INSERT INTO venue (name, capacity) VALUES
('GCCIS Building', 100),
('Gordon Field House', 500),
('Building 70, Room 2305', 30),
('MAGIC Center', 80),
('Engineering Hall', 150),
('Student Alumni Union', 200),
('Innovation Center', 60);

-- Insert sample events
INSERT INTO event (name, description, start_date, end_date, allowed_number, venue_id) VALUES
('RIT Hackathon 2025', 'Join us for a 24-hour coding challenge with prizes and free food!', '2025-11-15 09:00:00', '2025-11-16 09:00:00', 100, 1),
('Career Fair - Tech Companies', 'Meet recruiters from top tech companies. Bring your resume!', '2025-11-20 13:00:00', '2025-11-20 17:00:00', 500, 2),
('AI & Machine Learning Workshop', 'Learn the fundamentals of ML with hands-on exercises.', '2025-11-25 14:00:00', '2025-11-25 17:00:00', 30, 3),
('Game Development Showcase', 'Student game developers present their latest projects.', '2025-12-01 18:00:00', '2025-12-01 21:00:00', 80, 4),
('Cybersecurity Panel Discussion', 'Industry experts discuss the latest in cybersecurity threats.', '2025-12-05 16:00:00', '2025-12-05 18:00:00', 150, 5),
('Web Development Bootcamp', 'Intensive 3-day bootcamp covering modern web technologies.', '2025-12-10 09:00:00', '2025-12-12 17:00:00', 50, 1),
('Startup Pitch Competition', 'Watch student entrepreneurs pitch their innovative ideas.', '2025-12-15 14:00:00', '2025-12-15 18:00:00', 200, 6);

-- Insert sample attendees (password: password123 for all users)
INSERT INTO attendee (first_name, last_name, email, password, role_id) VALUES
('Admin', 'User', 'admin@rit.edu', '$2y$10$5fYlPzJPDJ.JBvZLN8LwOOYDvH0vGPPGlZCqJh1KPZi/L5w2j.6Wu', 1),
('Schwab', 'O', 'schwabo@rit.edu', '$2y$10$5fYlPzJPDJ.JBvZLN8LwOOYDvH0vGPPGlZCqJh1KPZi/L5w2j.6Wu', 2),
('Jordan', 'Student', 'jordan@rit.edu', '$2y$10$5fYlPzJPDJ.JBvZLN8LwOOYDvH0vGPPGlZCqJh1KPZi/L5w2j.6Wu', 2),
('Alex', 'Developer', 'alex@rit.edu', '$2y$10$5fYlPzJPDJ.JBvZLN8LwOOYDvH0vGPPGlZCqJh1KPZi/L5w2j.6Wu', 2),
('Sam', 'Designer', 'sam@rit.edu', '$2y$10$5fYlPzJPDJ.JBvZLN8LwOOYDvH0vGPPGlZCqJh1KPZi/L5w2j.6Wu', 2),
('Morgan', 'Engineer', 'morgan@rit.edu', '$2y$10$5fYlPzJPDJ.JBvZLN8LwOOYDvH0vGPPGlZCqJh1KPZi/L5w2j.6Wu', 2);

-- Insert sample registrations
INSERT INTO attendee_event (attendee_id, event_id) VALUES
(2, 1), -- Schwab -> Hackathon
(2, 3), -- Taylor -> AI Workshop
(3, 1), -- Jordan -> Hackathon
(3, 2), -- Jordan -> Career Fair
(3, 5), -- Jordan -> Cybersecurity
(4, 1), -- Alex -> Hackathon
(4, 4), -- Alex -> Game Dev
(5, 2), -- Sam -> Career Fair
(5, 3), -- Sam -> AI Workshop
(6, 1), -- Morgan -> Hackathon
(6, 3), -- Morgan -> AI Workshop
(6, 5); -- Morgan -> Cybersecurity
