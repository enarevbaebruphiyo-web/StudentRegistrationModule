-- schema.sql: builds the database for the Student Registration Module.
-- Lines starting with two dashes are comments.

-- Create the database, unless it already exists.
-- utf8mb4 lets us store accented letters and other special characters.
CREATE DATABASE IF NOT EXISTS student_registration
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

-- Work inside this database from now on.
USE student_registration;

-- Create the table that holds one row per student.
CREATE TABLE IF NOT EXISTS students (
    -- A number the database assigns automatically: 1, 2, 3...
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    -- NOT NULL means a value must be supplied.
    -- UNIQUE means no two students can share this value.
    admission_number VARCHAR(20) NOT NULL UNIQUE,

    -- VARCHAR(50) is text of up to 50 characters.
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    date_of_birth DATE NOT NULL,
    gender VARCHAR(10) NOT NULL,
    class_name VARCHAR(30) NOT NULL,

    -- Optional fields: NULL means "may be left empty".
    email VARCHAR(100) NULL,
    guardian_phone VARCHAR(20) NULL,

    -- Filled in automatically by the database.
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);