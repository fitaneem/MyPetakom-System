-- Sample database for running this module on its own.
-- The tables were rebuilt from the queries in the code. All data is made up.
CREATE DATABASE IF NOT EXISTS web_project CHARACTER SET utf8mb4;
USE web_project;

CREATE TABLE IF NOT EXISTS user (
  UserID VARCHAR(20) PRIMARY KEY,
  UserName VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS event (
  EventID VARCHAR(20) PRIMARY KEY,
  EventName VARCHAR(150) NOT NULL,
  EventDescription TEXT,
  EventDate DATE NOT NULL,
  EventTime TIME,
  EventLatitude VARCHAR(20),
  EventLongitude VARCHAR(20),
  EventApprovalLetter VARCHAR(255),
  EventStatus VARCHAR(20) NOT NULL DEFAULT 'Active',
  UserID VARCHAR(20)
);

CREATE TABLE IF NOT EXISTS committee (
  committeeID INT AUTO_INCREMENT PRIMARY KEY,
  UserID VARCHAR(20),
  committeeName VARCHAR(100) NOT NULL,
  committeeRole VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS meritclaim (
  MeritID INT AUTO_INCREMENT PRIMARY KEY,
  EventName VARCHAR(150) NOT NULL,
  DateOfEvent DATE,
  EventAdvisorName VARCHAR(100),
  MeritJustification TEXT,
  MeritLearnOutcome TEXT,
  MeritDoc VARCHAR(255),
  MeritStatus VARCHAR(20) NOT NULL DEFAULT 'Pending'
);

INSERT IGNORE INTO user VALUES ('U123', 'Event Advisor');
INSERT IGNORE INTO event (EventID, EventName, EventDescription, EventDate, EventTime, EventLatitude, EventLongitude, EventStatus, UserID) VALUES
('E001', 'Tech Talk', 'Sample event', DATE_ADD(CURDATE(), INTERVAL 14 DAY), '10:00', '3.543700', '103.428900', 'Active', 'U123'),
('E002', 'Coding Workshop', 'Sample event', DATE_ADD(CURDATE(), INTERVAL 30 DAY), '14:00', '3.543700', '103.428900', 'Active', 'U123'),
('E003', 'Sports Day', 'Sample event', DATE_ADD(CURDATE(), INTERVAL 45 DAY), '08:00', '3.543700', '103.428900', 'Cancelled', 'U123');
