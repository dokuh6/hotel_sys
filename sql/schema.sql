-- Users table (Member information)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255), -- Nullable for guest users if we treat them as temporary users, but better to keep separate
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Admins table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Room Types (Categories) - Includes multilingual content columns
CREATE TABLE IF NOT EXISTS room_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name_ja VARCHAR(100) NOT NULL,
    name_en VARCHAR(100) NOT NULL,
    description_ja TEXT,
    description_en TEXT,
    capacity INT NOT NULL DEFAULT 1,
    base_price DECIMAL(10, 2) NOT NULL, -- Base price per night
    image_path VARCHAR(255),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Rooms (Physical rooms)
CREATE TABLE IF NOT EXISTS rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_type_id INT NOT NULL,
    room_number VARCHAR(20) NOT NULL UNIQUE,
    status ENUM('available', 'maintenance') DEFAULT 'available',
    FOREIGN KEY (room_type_id) REFERENCES room_types(id)
);

-- Bookings
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT, -- Nullable for guest bookings
    guest_name VARCHAR(100), -- Used if user_id is NULL
    guest_email VARCHAR(255), -- Used if user_id is NULL
    guest_phone VARCHAR(20), -- Used if user_id is NULL
    check_in DATE NOT NULL,
    check_out DATE NOT NULL,
    guest_count INT NOT NULL DEFAULT 1,
    total_price DECIMAL(10, 2) NOT NULL,
    status ENUM('confirmed', 'cancelled', 'pending') DEFAULT 'confirmed',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Booking Rooms (Many-to-Many relation between Bookings and Rooms)
-- One booking can reserve multiple rooms, or just tracking which specific room was assigned
CREATE TABLE IF NOT EXISTS booking_rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    room_id INT NOT NULL,
    price_at_booking DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (booking_id) REFERENCES bookings(id),
    FOREIGN KEY (room_id) REFERENCES rooms(id)
);

-- Initial Admin User (password: admin123)
-- Hash generated using password_hash('admin123', PASSWORD_DEFAULT)
INSERT INTO admins (username, password_hash) VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Initial Room Types Data
INSERT INTO room_types (name_ja, name_en, description_ja, description_en, capacity, base_price) VALUES
('シングルルーム', 'Single Room', '快適な一人旅に最適なお部屋です。', 'Perfect for a comfortable solo trip.', 1, 8000),
('ダブルルーム', 'Double Room', 'カップルやご夫婦におすすめの広々としたお部屋です。', 'Spacious room recommended for couples.', 2, 15000),
('ファミリールーム', 'Family Room', 'ご家族でゆっくり過ごせる大きなお部屋です。', 'Large room for families to relax.', 4, 25000);

-- Initial Rooms Data
INSERT INTO rooms (room_type_id, room_number) VALUES
(1, '101'), (1, '102'), (1, '103'),
(2, '201'), (2, '202'),
(3, '301');
