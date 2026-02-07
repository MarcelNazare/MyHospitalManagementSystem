-- USERS TABLE

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    role ENUM('doctor', 'nurse'),
    email VARCHAR(100),
    password VARCHAR(255)
);

-- PATIENTS TABLE

CREATE TABLE patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100),
    last_name VARCHAR(100),
    age INT,
    gender ENUM(
        'male',
        'female',
        'do_not_specify'
    ),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- VISITS TABLE
DROP TABLE [IF EXISTS] visits;


CREATE TABLE visits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT,
    weight DECIMAL(5, 2),
    blood_pressure VARCHAR(20),
    status ENUM('positve','negative'),
    notes TEXT,
    doctor_id INT NULL,
    nurse_id INT NULL,
    visit_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients (id)
);