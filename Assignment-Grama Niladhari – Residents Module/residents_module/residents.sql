-- Database backup script: creates resident_database, the residents table and 10 sample records.
CREATE DATABASE IF NOT EXISTS resident_database CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE resident_database;

DROP TABLE IF EXISTS residents;
CREATE TABLE residents (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  dob DATE NOT NULL,
  nic VARCHAR(12) NOT NULL UNIQUE,
  address TEXT NOT NULL,
  phone VARCHAR(15) NOT NULL,
  email VARCHAR(100) NOT NULL,
  occupation VARCHAR(50) NULL,
  gender ENUM('Male','Female','Other') NOT NULL,
  registered_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO residents (full_name, dob, nic, address, phone, email, occupation, gender) VALUES
('Kasun Perera',        '1990-05-14', '199013501234', '12 Temple Road, Kandy',          '0771234567', 'kasun.perera@example.com',   'Teacher',          'Male'),
('Nimali Fernando',     '1985-11-02', '198530612345', '45 Lake Drive, Kandy',           '0712345678', 'nimali.f@example.com',       'Nurse',            'Female'),
('Sunil Jayasinghe',    '1972-03-21', '721234567V',   '7 Hill Street, Peradeniya',      '0723456789', 'sunil.j@example.com',        'Farmer',           'Male'),
('Anjali Wickramasinghe','1995-08-30','199524234567', '23 Station Road, Katugastota',   '0754567890', 'anjali.w@example.com',       'Software Engineer','Female'),
('Ruwan Silva',         '1988-01-09', '198800912345', '88 Main Street, Kundasale',      '0765678901', 'ruwan.silva@example.com',    'Shopkeeper',       'Male'),
('Dilini Rathnayake',   '2000-12-25', '200035912345', '5 Garden Lane, Kandy',           '0786789012', 'dilini.r@example.com',       'Student',          'Female'),
('Mahesh Gunawardena',  '1965-07-17', '651987654V',   '102 Temple Road, Kandy',         '0707890123', 'mahesh.g@example.com',       'Retired',          'Male'),
('Sanduni Herath',      '1992-04-05', '199209612345', '31 Park Avenue, Peradeniya',     '0778901234', 'sanduni.h@example.com',      'Accountant',       'Female'),
('Chamara Bandara',     '1979-09-12', '197925512345', '64 Lake Drive, Kandy',           '0719012345', 'chamara.b@example.com',      NULL,               'Male'),
('Alex Morgan',         '1998-06-18', '199816912345', '9 Church Street, Kundasale',     '0720123456', 'alex.morgan@example.com',    'Designer',         'Other');
