<?php
session_start();
include('database.php');

header('Content-Type: application/json');

$quiz_id = $_GET['quiz_id'] ?? 0;

$checkQuiz = mysqli_query($connect, "SHOW TABLES LIKE 'quiz'");
if(mysqli_num_rows($checkQuiz) == 0) {
    mysqli_query($connect, "CREATE TABLE quiz (
        id INT AUTO_INCREMENT PRIMARY KEY,
        quiz_title VARCHAR(200),
        subject VARCHAR(100),
        duration_minutes INT,
        total_questions INT,
        created_by VARCHAR(50),
        status VARCHAR(20) DEFAULT 'active',
        created_at DATETIME
    )");
    
    mysqli_query($connect, "INSERT INTO quiz (quiz_title, subject, duration_minutes, created_by, status, created_at) VALUES 
        ('Programming Basics Test', 'Computer Science', 15, 'faculty', 'active', NOW()),
        ('Web Development Quiz', 'Web Technologies', 20, 'faculty', 'active', NOW()),
        ('Database Concepts', 'Database Management', 15, 'faculty', 'active', NOW())
    ");
}

$checkTable = mysqli_query($connect, "SHOW TABLES LIKE 'quiz_questions'");
if(mysqli_num_rows($checkTable) == 0) {
    mysqli_query($connect, "CREATE TABLE quiz_questions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        quiz_id INT,
        question TEXT,
        option_a VARCHAR(500),
        option_b VARCHAR(500),
        option_c VARCHAR(500),
        option_d VARCHAR(500),
        correct_answer INT
    )");
    
    mysqli_query($connect, "INSERT INTO quiz_questions (quiz_id, question, option_a, option_b, option_c, option_d, correct_answer) VALUES
    (1, 'What is the capital of France?', 'London', 'Berlin', 'Paris', 'Madrid', 2),
    (1, 'Which planet is known as the Red Planet?', 'Venus', 'Mars', 'Jupiter', 'Saturn', 1),
    (1, 'What is 15 + 27?', '42', '41', '43', '44', 0),
    (1, 'Who wrote Romeo and Juliet?', 'Charles Dickens', 'William Shakespeare', 'Jane Austen', 'Mark Twain', 1),
    (1, 'What is the largest ocean on Earth?', 'Atlantic', 'Indian', 'Arctic', 'Pacific', 3),
    (1, 'Which element has the chemical symbol O?', 'Gold', 'Oxygen', 'Osmium', 'Oganesson', 1),
    (1, 'What year did World War II end?', '1943', '1944', '1945', '1946', 2),
    (1, 'What is the square root of 144?', '10', '11', '12', '13', 2),
    (1, 'Which country has the largest population?', 'India', 'USA', 'China', 'Indonesia', 2),
    (1, 'What is the hardest natural substance?', 'Gold', 'Iron', 'Diamond', 'Platinum', 2),
    
    (2, 'What does HTML stand for?', 'Hyper Text Markup Language', 'High Tech Modern Language', 'Home Tool Markup Language', 'Hyperlink Text Making Language', 0),
    (2, 'Which CSS property is used to change text color?', 'text-color', 'font-color', 'color', 'text-style', 2),
    (2, 'What is the correct HTML element for inserting a line break?', '<break>', '<lb>', '<br>', '<newline>', 2),
    (2, 'How do you declare a JavaScript variable?', 'var x = 5', 'variable x = 5', 'v x = 5', 'declare x = 5', 0),
    (2, 'Which HTML attribute specifies an alternate text for an image?', 'title', 'alt', 'src', 'description', 1),
    (2, 'What does CSS stand for?', 'Creative Style Sheets', 'Computer Style Sheets', 'Cascading Style Sheets', 'Colorful Style Sheets', 2),
    (2, 'Which tag is used to define a hyperlink?', '<link>', '<a>', '<href>', '<url>', 1),
    (2, 'How do you select an element with id \"demo\" in CSS?', '.demo', '#demo', 'demo', '*demo', 1),
    
    (3, 'What does SQL stand for?', 'Structured Query Language', 'Simple Query Language', 'Standard Query Language', 'Sequential Query Language', 0),
    (3, 'Which SQL keyword is used to retrieve data?', 'GET', 'FETCH', 'SELECT', 'RETRIEVE', 2),
    (3, 'What is a primary key?', 'A password for database', 'A unique identifier for a record', 'The first column', 'A type of data', 1),
    (3, 'Which join returns all rows when there is a match in either table?', 'INNER JOIN', 'LEFT JOIN', 'RIGHT JOIN', 'FULL JOIN', 3),
    (3, 'What does NULL represent in a database?', 'Zero', 'Empty string', 'A missing or unknown value', 'Space character', 2),
    (3, 'Which statement is used to delete a table?', 'DROP TABLE', 'DELETE TABLE', 'REMOVE TABLE', 'DEL TABLE', 0)
    ");
    
    mysqli_query($connect, "UPDATE quiz SET total_questions = 10 WHERE id = 1");
    mysqli_query($connect, "UPDATE quiz SET total_questions = 8 WHERE id = 2");
    mysqli_query($connect, "UPDATE quiz SET total_questions = 6 WHERE id = 3");
}

$quiz = mysqli_fetch_array(mysqli_query($connect, "SELECT * FROM quiz WHERE id=$quiz_id"));
$questions = [];
$result = mysqli_query($connect, "SELECT * FROM quiz_questions WHERE quiz_id=$quiz_id");
while($row = mysqli_fetch_array($result)) {
    $questions[] = [
        'id' => $row['id'],
        'question' => $row['question'],
        'options' => [$row['option_a'], $row['option_b'], $row['option_c'], $row['option_d']],
        'correct' => $row['correct_answer']
    ];
}

echo json_encode([
    'questions' => $questions,
    'duration' => $quiz ? $quiz['duration_minutes'] : 30
]);
?>
