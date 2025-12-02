CREATE DATABASE kisprojekt CHARACTER SET utf8mb4 COLLATE utf8mb4_hungarian_ci;
USE kisprojekt;

CREATE TABLE reg (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nev VARCHAR(255),
  loginnev VARCHAR(100),
  jelszo VARCHAR(255),
  szerepkor VARCHAR(20),
  auto BOOLEAN DEFAULT 0,
  pc BOOLEAN DEFAULT 0,
  mobil VARCHAR(255),
  email VARCHAR(255)
);
