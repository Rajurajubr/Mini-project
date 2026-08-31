CREATE DATABASE IF NOT EXISTS
student_teacher_system;

USE student_teacher_system;


CREATE TABLE users (

    id INT AUTO_INCREMENT PRIMARY KEY,

    user_id VARCHAR(50)
    UNIQUE NOT NULL,

    password VARCHAR(255)
    NOT NULL,

    role ENUM(
        'teacher',
        'student'
    ) NOT NULL,

    name VARCHAR(120)
    NOT NULL,

    email VARCHAR(150),

    phone VARCHAR(30),

    status ENUM(
        'active',
        'inactive'
    )
    DEFAULT 'active',

    created_at
    TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);


CREATE TABLE notes (

    id INT AUTO_INCREMENT PRIMARY KEY,

    teacher_id INT NOT NULL,

    title VARCHAR(200)
    NOT NULL,

    description TEXT,

    year VARCHAR(30)
    NOT NULL,

    semester VARCHAR(30)
    NOT NULL,

    subject VARCHAR(120)
    NOT NULL,

    file_name VARCHAR(255)
    NOT NULL,

    file_path VARCHAR(500)
    NOT NULL,

    file_type VARCHAR(120)
    NOT NULL,

    file_size BIGINT
    NOT NULL,

    created_at
    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY
    (teacher_id)
    REFERENCES users(id)

);


CREATE TABLE messages (

    id INT AUTO_INCREMENT PRIMARY KEY,

    student_id INT NOT NULL,

    teacher_id INT NOT NULL,

    subject VARCHAR(200)
    NOT NULL,

    message TEXT NOT NULL,

    reply TEXT,

    status ENUM(
        'new',
        'replied',
        'closed'
    )
    DEFAULT 'new',

    created_at
    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    replied_at DATETIME,

    FOREIGN KEY
    (student_id)
    REFERENCES users(id),

    FOREIGN KEY
    (teacher_id)
    REFERENCES users(id)

);


CREATE TABLE notifications (

    id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT NOT NULL,

    title VARCHAR(200)
    NOT NULL,

    body TEXT NOT NULL,

    is_read TINYINT(1)
    DEFAULT 0,

    created_at
    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY
    (user_id)
    REFERENCES users(id)

);


INSERT INTO users
(
    user_id,
    password,
    role,
    name,
    email,
    phone
)

VALUES

(
    'U11US24S0191',
    'Raju',
    'HASHED_PASSWORD_HERE',
    'student',
    '1st Year',
    'Semester 1'
),
(
    'U11US24S0100',
    'Teacher',
    'HASHED_PASSWORD_HERE',
    'teacher',
    NULL,
    NULL
);