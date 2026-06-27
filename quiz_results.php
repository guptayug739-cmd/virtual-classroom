<?php
session_start();
include('database.php');

header('Content-Type: application/json');

$checkTable = mysqli_query($connect, "SHOW TABLES LIKE 'quiz_results'");
if(mysqli_num_rows($checkTable) == 0) {
    mysqli_query($connect, "CREATE TABLE quiz_results (
        id INT AUTO_INCREMENT PRIMARY KEY,
        quiz_id INT,
        student_id VARCHAR(50),
        score DECIMAL(5,2),
        correct INT,
        total INT,
        time_taken INT,
        taken_at DATETIME
    )");
}

$data = json_decode(file_get_contents('php://input'), true);

$quiz_id = $data['quiz_id'];
$student_id = $data['student_id'];
$score = $data['score'];
$correct = $data['correct'];
$total = $data['total'];
$time_taken = $data['time_taken'];

$sql = "INSERT INTO quiz_results (quiz_id, student_id, score, correct, total, time_taken, taken_at) 
        VALUES ($quiz_id, '$student_id', $score, $correct, $total, $time_taken, NOW())";

if(mysqli_query($connect, $sql)) {
    echo json_encode(['success' => true, 'message' => 'Result saved successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error saving result']);
}
?>
