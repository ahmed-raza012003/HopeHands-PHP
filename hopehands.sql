-- HopeHands Database
-- Default Admin: username = admin, password = hopehands2024

CREATE DATABASE IF NOT EXISTS hopehands;
USE hopehands;

-- Admin Table
CREATE TABLE IF NOT EXISTS admin (
    admin_id   INT AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(100) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    added_on   DATETIME DEFAULT CURRENT_TIMESTAMP,
    last_updated DATETIME ON UPDATE CURRENT_TIMESTAMP,
    last_login DATETIME
);

-- Default admin (password = hopehands2024)
INSERT INTO admin (username, password) VALUES (
    'admin',
    '6c7d9a486e1a7e9e0917b78c5feaabd0bf2ea249f754512463c4fa6ac52957e5929f06b9382ed7b38aec17fdf5a7d9ecd0c4ffcd8b21813f9745739ee17c4519'
);

-- Campaign Table
CREATE TABLE IF NOT EXISTS campaign (
    campaign_id   INT AUTO_INCREMENT PRIMARY KEY,
    title         VARCHAR(200) NOT NULL,
    category      ENUM('Medical Assistance', 'Food for Families') NOT NULL,
    description   TEXT,
    goal_amount   DECIMAL(12,2) NOT NULL,
    raised_amount DECIMAL(12,2) DEFAULT 0,
    status        ENUM('Active', 'Completed', 'Paused') DEFAULT 'Active',
    added_on      DATETIME DEFAULT CURRENT_TIMESTAMP,
    last_updated  DATETIME ON UPDATE CURRENT_TIMESTAMP
);

-- Sample Campaigns
INSERT INTO campaign (title, category, description, goal_amount, raised_amount, status) VALUES
('Help Ali Ahmed Get Kidney Surgery', 'Medical Assistance', 'Ali Ahmed is a 34-year-old labourer from Lahore. He was recently diagnosed with kidney disease and requires urgent surgery. His family has no savings and cannot afford the hospital bills.', 150000, 85000, 'Active'),
('Chemotherapy Medicines for Fatima', 'Medical Assistance', 'Fatima is a 52-year-old mother of four diagnosed with breast cancer. She requires a full course of chemotherapy but cannot afford the medicines. Her husband is a daily-wage worker.', 200000, 120000, 'Active'),
('Monthly Food Packages for 50 Families', 'Food for Families', 'We are raising funds to provide monthly food packages including flour, rice, oil, pulses, and sugar to 50 struggling families in Karachi for three months.', 100000, 60000, 'Active'),
('Ration Drive for Flood Victims', 'Food for Families', 'Many families in flood-affected areas have lost everything. We are collecting donations to deliver emergency food rations to 100 families in need.', 80000, 45000, 'Active'),
('Heart Operation for 8-Year-Old Usman', 'Medical Assistance', 'Little Usman has a congenital heart defect and needs an urgent operation. His parents are daily-wage workers who cannot afford the hospital costs.', 250000, 70000, 'Active');

-- Donation Table
CREATE TABLE IF NOT EXISTS donation (
    donation_id       INT AUTO_INCREMENT PRIMARY KEY,
    donor_name        VARCHAR(100) NOT NULL,
    donor_email       VARCHAR(150) NOT NULL,
    donor_phone       VARCHAR(30),
    campaign_id       INT,
    donation_category ENUM('Medical Assistance', 'Food for Families', 'General Fund') NOT NULL,
    amount            DECIMAL(10,2) NOT NULL,
    message           TEXT,
    is_anonymous      TINYINT(1) DEFAULT 0,
    added_on          DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (campaign_id) REFERENCES campaign(campaign_id) ON DELETE SET NULL
);

-- Event Table
CREATE TABLE IF NOT EXISTS event (
    event_id     INT AUTO_INCREMENT PRIMARY KEY,
    title        VARCHAR(200) NOT NULL,
    description  TEXT,
    event_date   DATE NOT NULL,
    location     VARCHAR(200),
    status       ENUM('Upcoming', 'Completed', 'Cancelled') DEFAULT 'Upcoming',
    added_on     DATETIME DEFAULT CURRENT_TIMESTAMP,
    last_updated DATETIME ON UPDATE CURRENT_TIMESTAMP
);

-- Sample Events
INSERT INTO event (title, description, event_date, location, status) VALUES
('Annual Charity Dinner 2026', 'Join us for our annual fundraising dinner. Funds raised will go directly to our medical assistance campaigns. All are welcome.', '2026-12-25', 'Lahore, Punjab', 'Upcoming'),
('Ration Distribution Drive', 'Monthly ration bags will be distributed to 50 families in the slum area. Volunteers are welcome to join.', '2026-12-10', 'Karachi, Sindh', 'Upcoming'),
('Blood Donation Camp', 'Free blood donation camp in collaboration with local hospitals. Help save lives by donating blood.', '2026-11-15', 'Islamabad, Capital Territory', 'Completed');

-- Gallery Table
CREATE TABLE IF NOT EXISTS gallery (
    gallery_id   INT AUTO_INCREMENT PRIMARY KEY,
    image_name   VARCHAR(100) NOT NULL,
    caption      VARCHAR(200),
    added_on     DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Sample Gallery Images
INSERT INTO gallery (image_name, caption) VALUES
('medical-aid.jpg', 'Medical assistance provided to poor patients'),
('food-distribution.jpg', 'Food distribution drive for needy families'),
('community-event.jpg', 'Community event bringing people together'),
('family-help.jpg', 'Helping families in need'),
('hospital-visit.jpg', 'Our team visiting patients at the hospital'),
('patient-support.jpg', 'Patient support and counseling session'),
('ration-drive.jpg', 'Monthly ration drive distribution'),
('volunteer-day.jpg', 'Our dedicated volunteers at work');

-- Contact Message Table
CREATE TABLE IF NOT EXISTS contact_message (
    message_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name  VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL,
    phone      VARCHAR(30),
    subject    VARCHAR(200) NOT NULL,
    query_type VARCHAR(100),
    message    TEXT NOT NULL,
    added_on   DATETIME DEFAULT CURRENT_TIMESTAMP
);
