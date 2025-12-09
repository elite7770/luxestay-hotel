-- Database Schema Update for Hotel Reservation System V2

CREATE DATABASE IF NOT EXISTS hotel_reservation;
USE hotel_reservation;

-- Users Table (Added phone number)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Rooms Table (Added capacity, size, amenities)
CREATE TABLE IF NOT EXISTS rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_number INT NOT NULL UNIQUE,
    type VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    status ENUM('available', 'maintenance') DEFAULT 'available',
    description TEXT NULL,
    image_path VARCHAR(255) NULL,
    capacity INT DEFAULT 2,
    size VARCHAR(50) DEFAULT '30 sqm',
    amenities TEXT NULL, -- Stored as comma-separated values e.g., "wifi,tv,ac"
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Reservations Table (Added guests count, special requests)
CREATE TABLE IF NOT EXISTS reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    room_id INT NOT NULL,
    check_in DATE NOT NULL,
    check_out DATE NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    guests INT DEFAULT 1,
    special_requests TEXT NULL,
    status ENUM('pending', 'confirmed', 'checked_in', 'checked_out', 'canceled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (room_id) REFERENCES rooms(id)
);

-- Reviews Table (New)
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    room_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    comment TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (room_id) REFERENCES rooms(id)
);

-- Contact Messages Table (New)
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert Default Admin (if not exists)
INSERT IGNORE INTO users (name, email, password, role) VALUES 
('Admin User', 'admin@hotel.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insert Sample Rooms with more details
INSERT IGNORE INTO rooms (room_number, type, price, description, status, capacity, size, amenities, image_path) VALUES 
(101, 'Classic Single', 120.00, 'A cozy room designed for the solo traveler, featuring a comfortable single bed and a work desk.', 'available', 1, '25 sqm', 'wifi,tv,ac,minibar', 'https://images.unsplash.com/photo-1505693314120-0d443867891c?auto=format&fit=crop&w=1000&q=80'),
(102, 'Standard Double', 180.00, 'Perfect for couples, this room offers a queen-sized bed and a beautiful city view.', 'available', 2, '35 sqm', 'wifi,tv,ac,safe,minibar', 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=1000&q=80'),
(201, 'Executive Suite', 350.00, 'Experience luxury in our Executive Suite with a king bed, separate living area, and jacuzzi.', 'available', 4, '65 sqm', 'wifi,tv,ac,safe,minibar,jacuzzi,kitchen', 'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?auto=format&fit=crop&w=1000&q=80'),
(202, 'Family Deluxe', 280.00, 'Spacious room with two double beds, ideal for families.', 'available', 4, '50 sqm', 'wifi,tv,ac,safe', 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=1000&q=80');
