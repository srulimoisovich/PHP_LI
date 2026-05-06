CREATE DATABASE IF NOT EXISTS drivepulse_rent
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE drivepulse_rent;

DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS cars;
DROP TABLE IF EXISTS car_categories;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  phone VARCHAR(40) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
  created_at DATETIME NOT NULL
) ENGINE=InnoDB;

CREATE TABLE car_categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  description TEXT,
  created_at DATETIME NOT NULL
) ENGINE=InnoDB;

CREATE TABLE cars (
  id INT AUTO_INCREMENT PRIMARY KEY,
  brand VARCHAR(80) NOT NULL,
  model VARCHAR(120) NOT NULL,
  generation VARCHAR(80),
  year INT NOT NULL,
  category_id INT NOT NULL,
  transmission VARCHAR(60) NOT NULL,
  fuel_type VARCHAR(60) NOT NULL,
  engine VARCHAR(80) NOT NULL,
  horsepower INT NOT NULL,
  acceleration DECIMAL(4,1) NOT NULL,
  price_per_day DECIMAL(10,2) NOT NULL,
  deposit DECIMAL(10,2) NOT NULL,
  status ENUM('available', 'booked', 'service', 'hidden') NOT NULL DEFAULT 'available',
  image VARCHAR(500) NOT NULL,
  description TEXT NOT NULL,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL,
  CONSTRAINT fk_cars_category FOREIGN KEY (category_id) REFERENCES car_categories(id)
) ENGINE=InnoDB;

CREATE TABLE bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  car_id INT NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  total_price DECIMAL(10,2) NOT NULL,
  contact_phone VARCHAR(40) NOT NULL,
  client_comment TEXT,
  status ENUM('new', 'confirmed', 'rejected', 'completed', 'cancelled') NOT NULL DEFAULT 'new',
  created_at DATETIME NOT NULL,
  CONSTRAINT fk_bookings_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_bookings_car FOREIGN KEY (car_id) REFERENCES cars(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO users (name, email, phone, password_hash, role, created_at) VALUES
('Bordeniuc Ivan', 'admin@drivepulse.test', '+373 600 10 101', '$2y$10$rigoI8H00N341IND/kg3mOXQ0kIcvBAGl2uqMscGn5e7BctJkbmze', 'admin', NOW()),
('Raetchi Danila', 'raetchi.admin@drivepulse.test', '+373 600 10 102', '$2y$10$rigoI8H00N341IND/kg3mOXQ0kIcvBAGl2uqMscGn5e7BctJkbmze', 'admin', NOW()),
('Alex Ciobanu', 'user@drivepulse.test', '+373 681 22 330', '$2y$10$muuA.u3GFnnYr7A8sfEJDelbZCn6Vlh0oS1S8LMwijOqfbuOEsQVm', 'user', NOW());

INSERT INTO car_categories (name, description, created_at) VALUES
('Sport', 'Спортивные автомобили для динамичных городских маршрутов.', NOW()),
('Premium', 'Премиальные седаны и гран-туризмо для деловых встреч.', NOW()),
('SUV', 'Статусные внедорожники с комфортом бизнес-класса.', NOW()),
('Muscle Car', 'Американская мощность, звук и характер.', NOW()),
('Supercar', 'Максимум эмоций, скорости и внимания.', NOW());

INSERT INTO cars (brand, model, generation, year, category_id, transmission, fuel_type, engine, horsepower, acceleration, price_per_day, deposit, status, image, description, created_at, updated_at) VALUES
('BMW', 'M4 Competition', 'G82', 2023, 1, 'Automatic', 'Petrol', '3.0 Twin-Turbo', 510, 3.9, 260.00, 1200.00, 'available', 'assets/img/cars/bmw-m4-competition.jpg', 'Купе с резким характером, точным рулем и настоящей M-динамикой для ярких выходных.', NOW(), NOW()),
('BMW', 'M340i xDrive', 'G20', 2022, 2, 'Automatic', 'Petrol', '3.0 Turbo', 374, 4.4, 180.00, 900.00, 'available', 'assets/img/cars/bmw-m340i-xdrive.jpg', 'Быстрый бизнес-седан, который выглядит сдержанно, но едет с характером спорткара.', NOW(), NOW()),
('Mercedes-AMG', 'C 63', 'W205', 2021, 1, 'Automatic', 'Petrol', '4.0 V8 Biturbo', 510, 4.0, 240.00, 1100.00, 'booked', 'assets/img/cars/mercedes-amg-c63.jpg', 'AMG с V8, плотной посадкой и агрессивной подачей для тех, кто любит звук и скорость.', NOW(), NOW()),
('Audi', 'RS5', 'F5', 2022, 1, 'Automatic', 'Petrol', '2.9 V6 Biturbo', 450, 3.9, 230.00, 1000.00, 'available', 'assets/img/cars/audi-rs5.jpg', 'Купе quattro с холодной точностью, быстрым стартом и премиальным салоном.', NOW(), NOW()),
('Porsche', '911 Carrera', '992', 2023, 5, 'PDK', 'Petrol', '3.0 Twin-Turbo', 385, 4.2, 390.00, 2000.00, 'available', 'assets/img/cars/porsche-911-carrera.jpg', 'Икона Porsche: компактная, быстрая и идеально подходящая для особого события.', NOW(), NOW()),
('Cadillac', 'Escalade', 'V', 2023, 3, 'Automatic', 'Petrol', '6.2 Supercharged V8', 682, 4.4, 420.00, 2500.00, 'service', 'assets/img/cars/cadillac-escalade-v.jpg', 'Большой премиальный SUV с мощной харизмой, высоким комфортом и эффектным присутствием.', NOW(), NOW()),
('Dodge', 'Challenger', 'R/T', 2021, 4, 'Automatic', 'Petrol', '5.7 HEMI V8', 375, 5.1, 210.00, 900.00, 'available', 'assets/img/cars/dodge-challenger-rt.jpg', 'Muscle Car с грубым голосом V8 и настроением американских ночных дорог.', NOW(), NOW()),
('Range Rover', 'Sport', 'Dynamic', 2022, 3, 'Automatic', 'Diesel', '3.0 MHEV', 350, 5.9, 280.00, 1500.00, 'available', 'assets/img/cars/range-rover-sport.jpg', 'Статусный SUV для города, трассы и представительских встреч без компромисса в комфорте.', NOW(), NOW());

INSERT INTO bookings (user_id, car_id, start_date, end_date, total_price, contact_phone, client_comment, status, created_at) VALUES
(3, 1, '2026-05-12', '2026-05-14', 780.00, '+373 681 22 330', 'Нужен автомобиль для фотосессии и вечернего мероприятия.', 'new', NOW()),
(3, 5, '2026-05-20', '2026-05-21', 780.00, '+373 681 22 330', 'Интересует Porsche на выходные.', 'confirmed', NOW());
