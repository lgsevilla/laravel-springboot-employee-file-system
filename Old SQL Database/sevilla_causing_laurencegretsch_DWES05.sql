DROP DATABASE IF EXISTS users_db;
CREATE DATABASE users_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE users_db;

CREATE TABLE departments (
    dept_id   VARCHAR(10)  NOT NULL,
    dept_name VARCHAR(100) NOT NULL,
    PRIMARY KEY (dept_id),
    UNIQUE (dept_name)
) ENGINE=InnoDB;

CREATE TABLE users (
    user_id   INT NOT NULL AUTO_INCREMENT,
    firstname VARCHAR(50)  NOT NULL,
    lastname  VARCHAR(50)  NOT NULL,
    email     VARCHAR(100) NOT NULL,
    role      VARCHAR(100) NOT NULL,
    dept_id   VARCHAR(10)  NOT NULL,
    PRIMARY KEY (user_id),
    UNIQUE (email),
    CONSTRAINT fk_users_departments
        FOREIGN KEY (dept_id)
        REFERENCES departments(dept_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE employment_details (
    user_id          INT  NOT NULL,
    hire_date        DATE NOT NULL,
    termination_date DATE DEFAULT NULL,
    status VARCHAR(20)
        GENERATED ALWAYS AS (
            CASE
                WHEN termination_date IS NULL THEN 'active'
                ELSE 'inactive'
            END
        ) STORED,
    vested_date DATE
        GENERATED ALWAYS AS (
            DATE_ADD(hire_date, INTERVAL 3 YEAR)
        ) STORED,
    PRIMARY KEY (user_id),
    CONSTRAINT fk_employment_details_users
        FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO departments (dept_id, dept_name) VALUES
('HR', 'Human Resources'),
('OPS', 'Operations'),
('PB', 'Payroll & Billing'),
('ADM', 'National Admin Team');

INSERT INTO users (firstname, lastname, email, role, dept_id) VALUES
('Jane',   'Doe',   'jane.doe@company.com',   'Account Manager',           'OPS'),
('John',   'Smith', 'john.smith@company.com', 'Recruiter',                 'OPS'),
('Ana',    'Lopez', 'ana.lopez@company.com',  'Payroll Specialist',        'PB'),
('Carlos', 'Ruiz',  'carlos.ruiz@company.com','Accounts Receivable Agent', 'ADM'),
('Maria',  'Gomez', 'maria.gomez@company.com','HR Generalist',             'HR');

INSERT INTO employment_details (user_id, hire_date, termination_date) VALUES
(1, '2020-05-15', NULL),
(2, '2019-03-22', '2023-08-30'),
(3, '2021-11-01', NULL),
(4, '2018-07-10', NULL),
(5, '2022-01-05', NULL);