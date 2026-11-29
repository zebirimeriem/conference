
CREATE TABLE speakers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    institution VARCHAR(150),
    bio TEXT,
    photo VARCHAR(255)
);

CREATE TABLE talks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    speaker_id INT NOT NULL,
    talk_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    room VARCHAR(50),
    FOREIGN KEY (speaker_id) REFERENCES speakers(id)
);

CREATE TABLE participants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20),
    institution VARCHAR(150),
    registered_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
);


INSERT INTO speakers (full_name, institution, bio) VALUES
('Dr. Amina Benali', 'University of Constantine 2', 'Researcher in network security.'),
('Prof. Karim Haddad', 'University of Algiers', 'Specialist in artificial intelligence.'),
('Dr. Nadia Cherif', 'University of Oran', 'Expert in databases and data analysis.'),
('Prof. Yacine Mebarki', 'University of Setif', 'Researcher in embedded systems.'),
('Dr. Lamia Boudjemaa', 'University of Constantine 2', 'Specialist in web development.');

INSERT INTO talks (title, description, speaker_id, talk_date, start_time, end_time, room) VALUES
('Introduction to Cybersecurity', 'Basic threats and how to defend against them.', 1, '2027-01-15', '09:00:00', '10:00:00', 'Room A'),
('AI in Everyday Life', 'How artificial intelligence is used today.', 2, '2027-01-15', '10:30:00', '11:30:00', 'Room B'),
('Securing Your Network', 'Firewalls, VPNs and good practices.', 1, '2027-01-16', '09:00:00', '10:00:00', 'Room A'),
('Managing Data with SQL', 'How databases store and organize information.', 3, '2027-01-15', '14:00:00', '15:00:00', 'Room A'),
('Introduction to Embedded Systems', 'Small computers inside everyday devices.', 4, '2027-01-16', '10:30:00', '11:30:00', 'Room B'),
('Building Modern Websites', 'From a blank page to a working site.', 5, '2027-01-16', '14:00:00', '15:00:00', 'Room B');


INSERT INTO participants (full_name, email, phone, institution) VALUES
('Sara Ouali', 'sara@example.com', '0555000001', 'University of Constantine 2'),
('Ahmed Merabet', 'ahmed@example.com', '0555000002', 'University of Constantine 2'),
('Yasmine Khelifi', 'yasmine@example.com', '0555000003', 'University of Setif'),
('Rania Boukhalfa', 'rania@example.com', '0555000004', 'University of Algiers'),
('Walid Zerrouki', 'walid@example.com', '0555000005', 'University of Oran');

INSERT INTO admins (username, password_hash) VALUES
('admin', 'TEMPORARY_REPLACE_LATER');

SELECT talks.title, speakers.full_name, talks.start_time, talks.room
FROM talks
JOIN speakers ON talks.speaker_id = speakers.id;

CREATE TABLE conference_info (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    theme VARCHAR(200),
    description TEXT,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    venue_name VARCHAR(150),
    address VARCHAR(255),
    capacity INT NOT NULL DEFAULT 100
);

INSERT INTO conference_info
(title, theme, description, start_date, end_date, venue_name, address, capacity)
VALUES
('International Conference on Technology and Security 2027',
 'Building a safe digital future',
 'Two days of talks, discussions and meetings about cybersecurity, artificial intelligence and modern web development. Students, professionals and academics are welcome.',
 '2027-01-15', '2027-01-16',
 'Université Abdelhamid Mehri Constantine 2',
 'Nouvelle ville Ali Mendjeli, Constantine, Algeria',
 100);

 ALTER TABLE conference_info
ADD latitude DECIMAL(9,6),
ADD longitude DECIMAL(9,6);

UPDATE conference_info
SET latitude = 36.2478441, longitude = 6.5697359
WHERE id = 1;

ALTER TABLE conference_info
ADD context TEXT,
ADD objectives TEXT,
ADD audience TEXT,
ADD topics TEXT;

UPDATE conference_info SET
context = 'Digital technologies change quickly, and so do the threats that come with them. This conference brings together people who study, build and protect these technologies.',
objectives = 'Share recent research and good practices
Connect students, professionals and academics
Raise awareness about digital security',
audience = 'University students, IT professionals, researchers and teachers.',
topics = 'Cybersecurity
Artificial intelligence
Databases and data analysis
Embedded systems
Web development'
WHERE id = 1;

CREATE TABLE team_members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    role VARCHAR(100),
    institution VARCHAR(150),
    photo VARCHAR(255)
);

INSERT INTO team_members (full_name, role, institution) VALUES
('Dr. Samir Belkacem', 'Conference Chair', 'University of Constantine 2'),
('Dr. HoudaMansouri', 'Program Committee Chair', 'University of Constantine 2'),
('Mr. Anis Rahmani', 'Logistics Coordinator', 'University of Constantine 2'),
('Ms. Ines Ferhat', 'Communication Manager', 'University of Constantine 2');


ALTER TABLE participants
ADD last_name VARCHAR(100) NOT NULL DEFAULT '' AFTER id,
ADD first_name VARCHAR(100) NOT NULL DEFAULT '' AFTER last_name,
ADD category ENUM('Student','Professional','Academic') NOT NULL DEFAULT 'Student',
ADD status ENUM('pending','confirmed','rejected') NOT NULL DEFAULT 'pending',
ADD certificate_path VARCHAR(255) NULL;

UPDATE participants SET
    first_name = SUBSTRING_INDEX(full_name, ' ', 1),
    last_name  = SUBSTRING_INDEX(full_name, ' ', -1);

ALTER TABLE participants DROP COLUMN full_name;

UPDATE participants SET status = 'confirmed' WHERE id IN (1, 2, 3);
UPDATE participants SET category = 'Professional' WHERE id = 4;
UPDATE participants SET category = 'Academic' WHERE id = 5;

CREATE TABLE registration_sessions (
    participant_id INT NOT NULL,
    talk_id INT NOT NULL,
    PRIMARY KEY (participant_id, talk_id),
    FOREIGN KEY (participant_id) REFERENCES participants(id) ON DELETE CASCADE,
    FOREIGN KEY (talk_id) REFERENCES talks(id) ON DELETE CASCADE
);


CREATE TABLE messages_contact (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

ALTER TABLE admins CHANGE username email VARCHAR(150) NOT NULL;

