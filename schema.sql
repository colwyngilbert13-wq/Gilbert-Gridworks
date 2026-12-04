-- Gilbert Gridworks database. Import this once (phpMyAdmin > Import).
CREATE DATABASE IF NOT EXISTS gilbert_gridworks CHARACTER SET utf8mb4;
USE gilbert_gridworks;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(40) NOT NULL UNIQUE,
  email VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,          -- never store plain passwords
  is_admin TINYINT(1) NOT NULL DEFAULT 0,       -- first registered user becomes admin
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  email VARCHAR(120) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS portfolio_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(80) NOT NULL,
  category ENUM('Logos','Branding','Social Media') NOT NULL,
  description VARCHAR(255) NOT NULL,
  color_a CHAR(7) NOT NULL,
  color_b CHAR(7) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO portfolio_items (title,category,description,color_a,color_b) VALUES
('Pixel Brew Cafe','Logos','A coffee shop logo with a pixel-art cup that stays crisp when tiny.','#FF4F9A','#7A2CFF'),
('Torque Tune Garage','Branding','Badge, colours and signage for an independent car workshop.','#4DE3FF','#1F4FFF'),
('Lvl Up Tutoring','Logos','A rising-bars mark for a maths tutor who teaches through games.','#FFB84D','#FF4F9A'),
('Fieldhouse Fitness','Social Media','Post templates for a local gym''s weekly class schedule.','#5CFFB0','#1F7A9E'),
('Saltwater Surf Shop','Branding','Wave monogram and swing tags for a beachwear store.','#4DE3FF','#5CFFB0'),
('Crit Hit Comics','Social Media','Story and post kit for a comic shop''s new-release days.','#FF4F9A','#FFB84D');
