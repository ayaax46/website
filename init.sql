CREATE DATABASE IF NOT EXISTS mta_host;
USE mta_host;

CREATE TABLE servers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  description TEXT,
  players_now INT,
  players_max INT,
  logo VARCHAR(100),
  discord_link VARCHAR(255)
);

INSERT INTO servers (name, description, players_now, players_max, logo, discord_link) VALUES
('MTA Server 1','Awesome RP Server',12,64,'server1-logo.png','https://discord.gg/example1'),
('MTA Server 2','Fast Freeroam',20,60,'server2-logo.png','https://discord.gg/example2'),
('MTA Server 3','Drift Zone',8,50,'server3-logo.png','https://discord.gg/example3'),
('MTA Server 4','Race Mania',30,80,'server4-logo.png','https://discord.gg/example4'),
('MTA Server 5','Zombie Mode',15,70,'server5-logo.png','https://discord.gg/example5');

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE,
  password VARCHAR(255)
);
