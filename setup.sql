CREATE DATABASE IF NOT EXISTS db_persons;

USE db_persons;
CREATE TABLE IF NOT EXISTS person (
    id INT PRIMARY KEY,
    nom VARCHAR(20),
    prenom VARCHAR(20),
    points FLOAT
);

INSERT INTO person VALUES (1, "JOHN", "DOE", 15);
INSERT INTO person VALUES (2, "BOB", "CARLTON", 9);
SELECT * FROM person;
SELECT NOM, PRENOM FROM person;
DELETE FROM person WHERE id = 2;
UPDATE person SET points = 18 WHERE id = 1;
