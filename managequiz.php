<?php
session_start();

if ( $_SESSION[ "fidx" ] == "" || $_SESSION[ "fidx" ] == NULL ) {
    header( 'Location:facultylogin' );
}

$userid = $_SESSION[ "fidx" ];
$fname = $_SESSION[ "fname" ];
?>
<?php include('fhead.php'); ?>

<div class="admin-content">
    <div class="manage-header">
        <h2><i class="fa fa-brain"></i> Manage Quizzes</h2>
        <p>Create and manage quiz assessments for students</p>
    </div>

    <div class="manage-actions">
        <button class="btn-add" onclick="showAddQuiz()">
            <i class="fa fa-plus"></i> Create New Quiz
        </button>
    </div>

    <?php
    include('database.php');
    
    $checkTable = mysqli_query($connect, "SHOW TABLES LIKE 'quiz'");
    if(mysqli_num_rows($checkTable) == 0) {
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
    }
    
    $checkTable2 = mysqli_query($connect, "SHOW TABLES LIKE 'quiz_questions'");
    if(mysqli_num_rows($checkTable2) == 0) {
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
    }
    
    if(isset($_POST['create_quiz'])) {
        $title = mysqli_real_escape_string($connect, $_POST['quiz_title']);
        $subject = mysqli_real_escape_string($connect, $_POST['subject']);
        $duration = intval($_POST['duration']);
        
        $sql = "INSERT INTO quiz (quiz_title, subject, duration_minutes, created_by, status, created_at) 
                VALUES ('$title', '$subject', $duration, '$userid', 'active', NOW())";
        if(mysqli_query($connect, $sql)) {
            $quiz_id = mysqli_insert_id($connect);
            echo "<div class='alert alert-success'>Quiz created! Now add questions below.</div>";
            $_SESSION['last_quiz_id'] = $quiz_id;
        }
    }
    
    if(isset($_POST['add_question'])) {
        $quiz_id = $_POST['quiz_id'];
        $question = mysqli_real_escape_string($connect, $_POST['question']);
        $opt_a = mysqli_real_escape_string($connect, $_POST['option_a']);
        $opt_b = mysqli_real_escape_string($connect, $_POST['option_b']);
        $opt_c = mysqli_real_escape_string($connect, $_POST['option_c']);
        $opt_d = mysqli_real_escape_string($connect, $_POST['option_d']);
        $correct = intval($_POST['correct_answer']);
        
        $sql = "INSERT INTO quiz_questions (quiz_id, question, option_a, option_b, option_c, option_d, correct_answer) 
                VALUES ($quiz_id, '$question', '$opt_a', '$opt_b', '$opt_c', '$opt_d', $correct)";
        mysqli_query($connect, $sql);
        
        mysqli_query($connect, "UPDATE quiz SET total_questions=(SELECT COUNT(*) FROM quiz_questions WHERE quiz_id=$quiz_id) WHERE id=$quiz_id");
        echo "<div class='alert alert-success'>Question added successfully!</div>";
    }
    
    if(isset($_GET['delete_quiz'])) {
        $id = $_GET['delete_quiz'];
        mysqli_query($connect, "DELETE FROM quiz_questions WHERE quiz_id=$id");
        mysqli_query($connect, "DELETE FROM quiz WHERE id=$id");
        echo "<div class='alert alert-danger'>Quiz deleted successfully!</div>";
    }
    
    if(isset($_GET['delete_question'])) {
        $qid = $_GET['delete_question'];
        $quiz_id = $_GET['quiz_id'];
        mysqli_query($connect, "DELETE FROM quiz_questions WHERE id=$qid");
        mysqli_query($connect, "UPDATE quiz SET total_questions=(SELECT COUNT(*) FROM quiz_questions WHERE quiz_id=$quiz_id) WHERE id=$quiz_id");
        echo "<div class='alert alert-danger'>Question deleted!</div>";
    }
    
    $quizzes = mysqli_query($connect, "SELECT * FROM quiz ORDER BY created_at DESC");
    $editing_quiz = $_GET['edit_quiz'] ?? ($_SESSION['last_quiz_id'] ?? 0);
    ?>

    <div class="add-quiz-form" id="addQuizForm" style="display: <?php echo isset($_POST['create_quiz']) ? 'block' : 'none'; ?>;">
        <div class="form-card">
            <h3><i class="fa fa-clipboard-list"></i> Create New Quiz</h3>
            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label>Quiz Title</label>
                        <input type="text" name="quiz_title" class="form-control" placeholder="Enter quiz title" required>
                    </div>
                    <div class="form-group">
                        <label>Subject</label>
                        <input type="text" name="subject" class="form-control" placeholder="e.g., Mathematics" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Duration (minutes)</label>
                    <input type="number" name="duration" class="form-control" value="30" min="1" max="180" required style="max-width: 200px;">
                </div>
                <div class="form-actions">
                    <button type="button" class="btn-cancel" onclick="hideAddQuiz()">Cancel</button>
                    <button type="submit" name="create_quiz" class="btn-submit">Create Quiz</button>
                </div>
            </form>
        </div>
    </div>

    <?php if($editing_quiz > 0):
        $current_quiz = mysqli_fetch_array(mysqli_query($connect, "SELECT * FROM quiz WHERE id=$editing_quiz"));
        $questions = mysqli_query($connect, "SELECT * FROM quiz_questions WHERE quiz_id=$editing_quiz");
    ?>
    <div class="add-question-form" id="addQuestionForm">
        <div class="form-card">
            <h3><i class="fa fa-question-circle"></i> Add Questions to: <?php echo htmlspecialchars($current_quiz['quiz_title']); ?></h3>
            <form method="POST">
                <input type="hidden" name="quiz_id" value="<?php echo $editing_quiz; ?>">
                <div class="form-group">
                    <label>Question</label>
                    <textarea name="question" class="form-control" rows="3" placeholder="Enter your question" required></textarea>
                </div>
                <div class="options-grid">
                    <div class="option-input">
                        <span class="option-label">A</span>
                        <input type="text" name="option_a" class="form-control" placeholder="Option A" required>
                    </div>
                    <div class="option-input">
                        <span class="option-label">B</span>
                        <input type="text" name="option_b" class="form-control" placeholder="Option B" required>
                    </div>
                    <div class="option-input">
                        <span class="option-label">C</span>
                        <input type="text" name="option_c" class="form-control" placeholder="Option C" required>
                    </div>
                    <div class="option-input">
                        <span class="option-label">D</span>
                        <input type="text" name="option_d" class="form-control" placeholder="Option D" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Correct Answer</label>
                    <select name="correct_answer" class="form-control" required style="max-width: 200px;">
                        <option value="0">A</option>
                        <option value="1">B</option>
                        <option value="2">C</option>
                        <option value="3">D</option>
                    </select>
                </div>
                <div class="form-actions">
                    <a href="?" class="btn-cancel">Done Adding</a>
                    <button type="submit" name="add_question" class="btn-submit">Add Question</button>
                </div>
            </form>
            
            <?php if(mysqli_num_rows($questions) > 0): ?>
            <div class="added-questions">
                <h4>Added Questions (<?php echo mysqli_num_rows($questions); ?>)</h4>
                <?php while($q = mysqli_fetch_array($questions)): ?>
                    <div class="question-item">
                        <div class="question-text">
                            <span class="q-num">Q<?php echo $q['id']; ?>:</span> <?php echo htmlspecialchars($q['question']); ?>
                            <span class="correct-badge">Answer: <?php echo chr(65 + $q['correct_answer']); ?></span>
                        </div>
                        <a href="?delete_question=<?php echo $q['id']; ?>&edit_quiz=<?php echo $editing_quiz; ?>" class="btn-delete-q" onclick="return confirm('Delete this question?')">
                            <i class="fa fa-trash"></i>
                        </a>
                    </div>
                <?php endwhile; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <div class="quizzes-list">
        <h3><i class="fa fa-list"></i> All Quizzes</h3>
        <?php if(mysqli_num_rows($quizzes) > 0): ?>
            <div class="quiz-grid">
                <?php while($quiz = mysqli_fetch_array($quizzes)): ?>
                    <div class="quiz-card-manage">
                        <div class="quiz-header-card">
                            <div class="quiz-icon-card">
                                <i class="fa fa-file-alt"></i>
                            </div>
                            <div class="quiz-status <?php echo $quiz['status']; ?>">
                                <?php echo ucfirst($quiz['status']); ?>
                            </div>
                        </div>
                        <h4><?php echo htmlspecialchars($quiz['quiz_title']); ?></h4>
                        <p><i class="fa fa-book"></i> <?php echo htmlspecialchars($quiz['subject']); ?></p>
                        <div class="quiz-meta-card">
                            <span><i class="fa fa-clock"></i> <?php echo $quiz['duration_minutes']; ?> min</span>
                            <span><i class="fa fa-question-circle"></i> <?php echo $quiz['total_questions']; ?> questions</span>
                        </div>
                        <div class="quiz-actions-card">
                            <a href="?edit_quiz=<?php echo $quiz['id']; ?>" class="btn-edit">
                                <i class="fa fa-edit"></i> Manage
                            </a>
                            <a href="?delete_quiz=<?php echo $quiz['id']; ?>" class="btn-delete" onclick="return confirm('Delete this quiz?')">
                                <i class="fa fa-trash"></i>
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fa fa-clipboard-list"></i>
                <h3>No Quizzes Created</h3>
                <p>Create your first quiz to start assessing students.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function showAddQuiz() {
    document.getElementById('addQuizForm').style.display = 'block';
    document.getElementById('addQuizForm').scrollIntoView({ behavior: 'smooth' });
}

function hideAddQuiz() {
    document.getElementById('addQuizForm').style.display = 'none';
}
</script>

<style>
.manage-header {
    margin-bottom: 25px;
}
.manage-header h2 {
    color: #2d3748;
    font-size: 1.8rem;
    margin-bottom: 8px;
}
.manage-header h2 i {
    color: #f39c12;
    margin-right: 10px;
}
.manage-header p {
    color: #858796;
    margin: 0;
}

.manage-actions {
    margin-bottom: 25px;
}
.btn-add {
    background: linear-gradient(135deg, #f39c12, #d68910);
    color: #fff;
    border: none;
    padding: 12px 25px;
    border-radius: 8px;
    font-size: 0.95rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
}
.btn-add:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(243, 156, 18, 0.4);
}

.add-quiz-form, .add-question-form {
    margin-bottom: 25px;
}
.form-card {
    background: #fff;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}
.form-card h3 {
    color: #2d3748;
    margin-bottom: 20px;
    font-size: 1.2rem;
}
.form-card h3 i {
    color: #f39c12;
    margin-right: 8px;
}
.form-group {
    margin-bottom: 15px;
}
.form-group label {
    display: block;
    color: #2d3748;
    font-weight: 500;
    margin-bottom: 6px;
}
.form-group .form-control {
    width: 100%;
    padding: 10px 12px;
    border: 2px solid #e8f5e9;
    border-radius: 8px;
}
.form-group .form-control:focus {
    outline: none;
    border-color: #f39c12;
}
.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}
.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 15px;
}
.btn-cancel {
    background: #f8f9fc;
    color: #858796;
    border: none;
    padding: 10px 20px;
    border-radius: 8px;
    cursor: pointer;
    text-decoration: none;
}
.btn-cancel:hover { background: #eee; color: #2d3748; }
.btn-submit {
    background: linear-gradient(135deg, #f39c12, #d68910);
    color: #fff;
    border: none;
    padding: 10px 20px;
    border-radius: 8px;
    cursor: pointer;
}
.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(243, 156, 18, 0.4);
}

.options-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
    margin-bottom: 15px;
}
.option-input {
    display: flex;
    align-items: center;
    gap: 10px;
}
.option-label {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: #f39c12;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
}

.added-questions {
    margin-top: 25px;
    padding-top: 20px;
    border-top: 1px solid #eee;
}
.added-questions h4 {
    color: #2d3748;
    margin-bottom: 15px;
}
.question-item {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 12px 15px;
    background: #f8f9fc;
    border-radius: 8px;
    margin-bottom: 10px;
}
.question-text {
    color: #2d3748;
    font-size: 0.9rem;
    flex: 1;
}
.q-num {
    font-weight: 600;
    color: #f39c12;
}
.correct-badge {
    background: #e8f5e9;
    color: #1cc88a;
    padding: 2px 8px;
    border-radius: 4px;
    font-size: 0.75rem;
    margin-left: 10px;
}
.btn-delete-q {
    color: #e74a3b;
    padding: 5px;
}
.btn-delete-q:hover { color: #c0392b; }

.quizzes-list {
    margin-top: 30px;
}
.quizzes-list h3 {
    color: #2d3748;
    margin-bottom: 20px;
    font-size: 1.2rem;
}
.quizzes-list h3 i {
    color: #f39c12;
    margin-right: 8px;
}
.quiz-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 20px;
}
.quiz-card-manage {
    background: #fff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
}
.quiz-card-manage:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.12);
}
.quiz-header-card {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}
.quiz-icon-card {
    width: 45px;
    height: 45px;
    border-radius: 10px;
    background: linear-gradient(135deg, #e74a3b, #c0392b);
    display: flex;
    align-items: center;
    justify-content: center;
}
.quiz-icon-card i {
    color: #fff;
    font-size: 1.3rem;
}
.quiz-status {
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
}
.quiz-status.active { background: #e8f5e9; color: #1cc88a; }
.quiz-status.inactive { background: #f8f9fc; color: #858796; }

.quiz-card-manage h4 {
    color: #2d3748;
    font-size: 1.1rem;
    margin: 0 0 8px;
}
.quiz-card-manage p {
    color: #858796;
    font-size: 0.85rem;
    margin: 0 0 15px;
}
.quiz-card-manage p i {
    color: #f39c12;
    margin-right: 5px;
}
.quiz-meta-card {
    display: flex;
    gap: 15px;
    margin-bottom: 15px;
}
.quiz-meta-card span {
    color: #858796;
    font-size: 0.8rem;
}
.quiz-meta-card i {
    color: #f39c12;
    margin-right: 4px;
}
.quiz-actions-card {
    display: flex;
    gap: 10px;
}
.btn-edit {
    flex: 1;
    background: #f39c12;
    color: #fff;
    border: none;
    padding: 8px 15px;
    border-radius: 6px;
    text-decoration: none;
    text-align: center;
    font-size: 0.85rem;
}
.btn-edit:hover { background: #d68910; }
.btn-delete {
    background: #e74a3b;
    color: #fff;
    border: none;
    padding: 8px 12px;
    border-radius: 6px;
}
.btn-delete:hover { background: #c0392b; }

.empty-state {
    text-align: center;
    padding: 60px 20px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}
.empty-state i {
    font-size: 4rem;
    color: #ddd;
    margin-bottom: 20px;
}
.empty-state h3 { color: #2d3748; margin-bottom: 10px; }
.empty-state p { color: #858796; }

.alert {
    padding: 15px 20px;
    border-radius: 8px;
    margin-bottom: 20px;
}
.alert-success { background: #e8f5e9; color: #1cc88a; border: 1px solid #c8e6c9; }
.alert-danger { background: #ffe0e0; color: #e74a3b; border: 1px solid #ffcdd2; }

@media (max-width: 768px) {
    .form-row, .options-grid { grid-template-columns: 1fr; }
    .quiz-grid { grid-template-columns: 1fr; }
}
</style>

</main>

<footer style="background: #fff; padding: 20px 30px; margin-left: var(--sidebar-width); border-top: 1px solid #e3e6f0;">
    <p style="margin: 0; color: var(--secondary-color); font-size: 0.85rem;">
        This project is made by YUG GUPTA
    </p>
</footer>

<script src="js/jquery.js"></script>
<script src="js/bootstrap.min.js"></script>

</body>
</html>
