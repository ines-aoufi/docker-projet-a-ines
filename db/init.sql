CREATE DATABASE IF NOT EXISTS bandnames;
USE bandnames;

CREATE TABLE adjectives (
    id INT AUTO_INCREMENT PRIMARY KEY,
    word VARCHAR(100) NOT NULL
);

CREATE TABLE nouns (
    id INT AUTO_INCREMENT PRIMARY KEY,
    word VARCHAR(100) NOT NULL
);

INSERT INTO adjectives(word) VALUES
('Golden'),
('Last'),
('Wild'),
('Silent'),
('Electric'),
('Midnight'),
('Fuzzy'),
('Burning'),
('Lucky'),
('Hidden');

INSERT INTO nouns(word) VALUES
('Dragons'),
('Llamas'),
('Bunnies'),
('Clouds'),
('Pirates'),
('Demons'),
('Stars'),
('Biscuits'),
('Knights'),
('Elves');
