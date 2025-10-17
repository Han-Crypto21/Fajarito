-- Create students table
CREATE TABLE IF NOT EXISTS students (
    student_id VARCHAR(20) PRIMARY KEY,
    name VARCHAR(100),
    section VARCHAR(50),
    email VARCHAR(100)
);

-- Create attendance table
CREATE TABLE IF NOT EXISTS attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(20),
    date DATE,
    time TIME,
    FOREIGN KEY (student_id) REFERENCES students(student_id)
);

-- Insert sample student data
INSERT INTO students (student_id, name, section, email) VALUES
('2023001', 'Juan Dela Cruz', 'BSIT 3A', 'juan.delacruz@panpacificu.edu.ph'),
('2023002', 'Maria Clara', 'BSIT 3B', 'maria.clara@panpacificu.edu.ph');
