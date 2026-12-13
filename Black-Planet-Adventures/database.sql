-- Fictional tour inventory for the class demonstration.
CREATE TABLE IF NOT EXISTS tours (id INT PRIMARY KEY, name VARCHAR(100) NOT NULL, duration_days INT NOT NULL, seats INT NOT NULL);
INSERT IGNORE INTO tours VALUES (1,'Mars Explorer',240,12),(2,'Olympus Mons Expedition',270,8),(3,'Red Planet Discovery',250,16),(4,'Phobos Flyby',210,10),(5,'Mars Research Tour',300,6);
CREATE TABLE IF NOT EXISTS employee_login (
 userid VARCHAR(50) PRIMARY KEY, password_hash VARCHAR(255) NOT NULL
);
