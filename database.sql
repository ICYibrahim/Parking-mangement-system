-- Database Name: parking_db
CREATE DATABASE IF NOT EXISTS parking_db;
USE parking_db;

-- Table: ParkingSlots
CREATE TABLE IF NOT EXISTS ParkingSlots (
    slot_id INT AUTO_INCREMENT PRIMARY KEY,
    slot_number VARCHAR(10) NOT NULL UNIQUE,
    status ENUM('Available', 'Occupied') NOT NULL DEFAULT 'Available'
);

-- Table: Vehicles
CREATE TABLE IF NOT EXISTS Vehicles (
    vehicle_id INT AUTO_INCREMENT PRIMARY KEY,
    number_plate VARCHAR(20) NOT NULL UNIQUE,
    owner_name VARCHAR(100) NOT NULL
);

-- Table: ParkingRecords
CREATE TABLE IF NOT EXISTS ParkingRecords (
    record_id INT AUTO_INCREMENT PRIMARY KEY,
    vehicle_id INT NOT NULL,
    slot_id INT NOT NULL,
    entry_time DATETIME DEFAULT CURRENT_TIMESTAMP,
    exit_time DATETIME NULL DEFAULT NULL,
    FOREIGN KEY (vehicle_id) REFERENCES Vehicles(vehicle_id) ON DELETE CASCADE,
    FOREIGN KEY (slot_id) REFERENCES ParkingSlots(slot_id) ON DELETE CASCADE
);

-- Insert 10 Initial Parking Slots
INSERT INTO ParkingSlots (slot_number, status) VALUES 
('A1', 'Available'),
('A2', 'Available'),
('A3', 'Available'),
('A4', 'Available'),
('A5', 'Available'),
('B1', 'Available'),
('B2', 'Available'),
('B3', 'Available'),
('B4', 'Available'),
('B5', 'Available')
ON DUPLICATE KEY UPDATE slot_number = slot_number;
