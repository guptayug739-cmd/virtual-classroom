<?php
session_start();

if ( $_SESSION[ "sidx" ] == "" || $_SESSION[ "sidx" ] == NULL ) {
    header( 'Location:studentlogin' );
}

$userid = $_SESSION[ "sidx" ];
$userfname = $_SESSION[ "fname" ];
$userlname = $_SESSION[ "lname" ];
?>
<?php include('studenthead.php'); ?>

<div class="admin-content">
    <div class="quiz-header">
        <h2><i class="fa fa-brain"></i> Quiz Interface</h2>
        <p>Test your knowledge with timed quizzes</p>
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
    
    $quizzes = mysqli_query($connect, "SELECT * FROM quiz WHERE status='active'");
    $hasQuizzes = mysqli_num_rows($quizzes) > 0;
    ?>

    <div class="quiz-container">
        <?php if($hasQuizzes): ?>
            <?php while($quiz = mysqli_fetch_array($quizzes)): ?>
                <div class="quiz-card">
                    <div class="quiz-info">
                        <div class="quiz-icon">
                            <i class="fa fa-file-alt"></i>
                        </div>
                        <div class="quiz-details">
                            <h3><?php echo htmlspecialchars($quiz['quiz_title']); ?></h3>
                            <div class="quiz-meta">
                                <span><i class="fa fa-book"></i> <?php echo htmlspecialchars($quiz['subject']); ?></span>
                                <span><i class="fa fa-clock"></i> <?php echo $quiz['duration_minutes']; ?> mins</span>
                                <span><i class="fa fa-question-circle"></i> <?php echo $quiz['total_questions']; ?> Questions</span>
                            </div>
                        </div>
                    </div>
                    <button class="btn-start-quiz" onclick="startQuiz(<?php echo $quiz['id']; ?>)">
                        <i class="fa fa-play"></i> Start Quiz
                    </button>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="fa fa-clipboard-list"></i>
                <h3>No Active Quizzes</h3>
                <p>Check back later for new quizzes from your faculty.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="modal fade" id="quizModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content quiz-modal-content">
            <div class="quiz-progress-bar">
                <div class="quiz-progress-fill" id="progressFill"></div>
            </div>
            <div class="quiz-modal-header">
                <div class="quiz-timer" id="quizTimer">
                    <i class="fa fa-clock"></i>
                    <span id="timerDisplay">00:00</span>
                </div>
                <button type="button" class="close quiz-close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" id="quizBody">
            </div>
        </div>
    </div>
</div>

<script>
let currentQuizId = null;
let questions = [];
let currentQuestion = 0;
let answers = {};
let timerInterval = null;
let totalTime = 0;
let timeRemaining = 0;

function startQuiz(quizId) {
    currentQuizId = quizId;
    fetchQuestions(quizId);
}

function fetchQuestions(quizId) {
    fetch('quiz_questions.php?quiz_id=' + quizId)
        .then(response => response.json())
        .then(data => {
            questions = data.questions;
            totalTime = data.duration * 60;
            timeRemaining = totalTime;
            currentQuestion = 0;
            answers = {};
            
            if (questions.length === 0) {
                alert('No questions available for this quiz.');
                return;
            }
            
            startTimer();
            renderQuestion();
            $('#quizModal').modal('show');
        })
        .catch(error => {
            console.error('Error fetching questions:', error);
            alert('Error loading quiz questions.');
        });
}

function startTimer() {
    updateTimerDisplay();
    timerInterval = setInterval(() => {
        timeRemaining--;
        updateTimerDisplay();
        if (timeRemaining <= 0) {
            clearInterval(timerInterval);
            submitQuiz();
        }
    }, 1000);
}

function updateTimerDisplay() {
    const minutes = Math.floor(timeRemaining / 60);
    const seconds = timeRemaining % 60;
    document.getElementById('timerDisplay').textContent = 
        String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');
    
    const timerEl = document.getElementById('quizTimer');
    if (timeRemaining <= 60) {
        timerEl.classList.add('warning');
    }
}

function renderQuestion() {
    const q = questions[currentQuestion];
    const progress = ((currentQuestion + 1) / questions.length) * 100;
    document.getElementById('progressFill').style.width = progress + '%';
    
    let optionsHtml = '';
    q.options.forEach((option, index) => {
        const letter = String.fromCharCode(65 + index);
        const isSelected = answers[q.id] == index;
        optionsHtml += `
            <div class="quiz-option ${isSelected ? 'selected' : ''}" onclick="selectOption(${q.id}, ${index})">
                <span class="option-letter">${letter}</span>
                <span class="option-text">${option}</span>
            </div>
        `;
    });
    
    document.getElementById('quizBody').innerHTML = `
        <div class="question-header">
            <span class="question-number">Question ${currentQuestion + 1} of ${questions.length}</span>
        </div>
        <h3 class="question-text">${q.question}</h3>
        <div class="options-container">
            ${optionsHtml}
        </div>
        <div class="question-navigation">
            <button class="btn-nav btn-prev" onclick="prevQuestion()" ${currentQuestion === 0 ? 'disabled' : ''}>
                <i class="fa fa-arrow-left"></i> Previous
            </button>
            <div class="question-dots">
                ${questions.map((_, i) => `
                    <span class="question-dot ${i === currentQuestion ? 'active' : ''} ${answers[questions[i].id] !== undefined ? 'answered' : ''}" 
                          onclick="goToQuestion(${i})"></span>
                `).join('')}
            </div>
            ${currentQuestion === questions.length - 1 ? 
                `<button class="btn-nav btn-submit" onclick="submitQuiz()">
                    <i class="fa fa-check"></i> Submit
                </button>` : 
                `<button class="btn-nav btn-next" onclick="nextQuestion()">
                    Next <i class="fa fa-arrow-right"></i>
                </button>`
            }
        </div>
    `;
}

function selectOption(questionId, optionIndex) {
    answers[questionId] = optionIndex;
    renderQuestion();
}

function nextQuestion() {
    if (currentQuestion < questions.length - 1) {
        currentQuestion++;
        renderQuestion();
    }
}

function prevQuestion() {
    if (currentQuestion > 0) {
        currentQuestion--;
        renderQuestion();
    }
}

function goToQuestion(index) {
    currentQuestion = index;
    renderQuestion();
}

function submitQuiz() {
    clearInterval(timerInterval);
    
    let correct = 0;
    questions.forEach(q => {
        if (answers[q.id] === q.correct) {
            correct++;
        }
    });
    
    const score = Math.round((correct / questions.length) * 100);
    const timeTaken = totalTime - timeRemaining;
    const minutes = Math.floor(timeTaken / 60);
    const seconds = timeTaken % 60;
    
    document.getElementById('quizBody').innerHTML = `
        <div class="quiz-result">
            <div class="result-icon ${score >= 70 ? 'success' : score >= 40 ? 'warning' : 'danger'}">
                <i class="fa ${score >= 70 ? 'fa-trophy' : score >= 40 ? 'fa-thumbs-up' : 'fa-exclamation-circle'}"></i>
            </div>
            <h2>Quiz Completed!</h2>
            <div class="result-score">
                <span class="score-value">${score}%</span>
                <span class="score-label">Your Score</span>
            </div>
            <div class="result-stats">
                <div class="stat">
                    <span class="stat-value">${correct}/${questions.length}</span>
                    <span class="stat-label">Correct Answers</span>
                </div>
                <div class="stat">
                    <span class="stat-value">${minutes}:${String(seconds).padStart(2, '0')}</span>
                    <span class="stat-label">Time Taken</span>
                </div>
            </div>
            <button class="btn-result" onclick="closeQuizModal()">
                <i class="fa fa-arrow-left"></i> Back to Quizzes
            </button>
        </div>
    `;
    
    fetch('quiz_results.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            quiz_id: currentQuizId,
            student_id: '<?php echo $userid; ?>',
            score: score,
            correct: correct,
            total: questions.length,
            time_taken: timeTaken
        })
    });
}

function closeQuizModal() {
    $('#quizModal').modal('hide');
    location.reload();
}

$('#quizModal').on('hidden.bs.modal', function () {
    clearInterval(timerInterval);
});
</script>

<style>
.quiz-header {
    margin-bottom: 30px;
}
.quiz-header h2 {
    color: #2d3748;
    font-size: 1.8rem;
    margin-bottom: 8px;
}
.quiz-header h2 i {
    color: #1cc88a;
    margin-right: 10px;
}
.quiz-header p {
    color: #858796;
    margin: 0;
}

.quiz-container {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.quiz-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    padding: 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: all 0.3s ease;
}
.quiz-card:hover {
    box-shadow: 0 4px 15px rgba(0,0,0,0.12);
    transform: translateY(-2px);
}

.quiz-info {
    display: flex;
    align-items: center;
    gap: 20px;
}
.quiz-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    background: linear-gradient(135deg, #e74a3b, #c0392b);
    display: flex;
    align-items: center;
    justify-content: center;
}
.quiz-icon i {
    font-size: 1.8rem;
    color: #fff;
}
.quiz-details h3 {
    color: #2d3748;
    font-size: 1.2rem;
    margin: 0 0 8px;
}
.quiz-meta {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}
.quiz-meta span {
    color: #858796;
    font-size: 0.85rem;
}
.quiz-meta i {
    color: #1cc88a;
    margin-right: 5px;
}

.btn-start-quiz {
    background: linear-gradient(135deg, #1cc88a, #13855c);
    color: #fff;
    border: none;
    padding: 12px 25px;
    border-radius: 8px;
    font-size: 0.95rem;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
}
.btn-start-quiz:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 15px rgba(28, 200, 138, 0.4);
}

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
.empty-state h3 {
    color: #2d3748;
    margin-bottom: 10px;
}
.empty-state p {
    color: #858796;
}

.quiz-modal-content {
    border-radius: 15px;
    overflow: hidden;
}

.quiz-progress-bar {
    height: 4px;
    background: #e8f5e9;
}
.quiz-progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #1cc88a, #36b9cc);
    width: 0%;
    transition: width 0.3s ease;
}

.quiz-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 25px;
    background: #fff;
    border-bottom: 1px solid #eee;
}
.quiz-timer {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 15px;
    background: #f8f9fc;
    border-radius: 8px;
    font-weight: 600;
    color: #2d3748;
}
.quiz-timer.warning {
    background: #ffe0e0;
    color: #e74a3b;
    animation: pulse 1s infinite;
}
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.7; }
}
.quiz-close {
    font-size: 2rem;
    color: #858796;
}

.question-header {
    margin-bottom: 15px;
}
.question-number {
    color: #1cc88a;
    font-weight: 600;
    font-size: 0.9rem;
}
.question-text {
    color: #2d3748;
    font-size: 1.3rem;
    margin-bottom: 25px;
    line-height: 1.6;
}

.options-container {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-bottom: 25px;
}
.quiz-option {
    display: flex;
    align-items: center;
    padding: 15px 20px;
    background: #f8f9fc;
    border: 2px solid transparent;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.3s ease;
}
.quiz-option:hover {
    background: #e8f5e9;
    border-color: #1cc88a;
}
.quiz-option.selected {
    background: #e8f5e9;
    border-color: #1cc88a;
}
.option-letter {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    color: #2d3748;
    margin-right: 15px;
}
.quiz-option.selected .option-letter {
    background: #1cc88a;
    color: #fff;
}
.option-text {
    color: #2d3748;
    font-size: 1rem;
}

.question-navigation {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 20px;
    border-top: 1px solid #eee;
}
.question-dots {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    justify-content: center;
}
.question-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: #ddd;
    cursor: pointer;
    transition: all 0.3s ease;
}
.question-dot.active {
    background: #1cc88a;
    transform: scale(1.2);
}
.question-dot.answered {
    background: #36b9cc;
}
.btn-nav {
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    font-size: 0.9rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}
.btn-prev, .btn-next {
    background: #f8f9fc;
    color: #2d3748;
}
.btn-prev:hover:not(:disabled), .btn-next:hover {
    background: #e8f5e9;
}
.btn-prev:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}
.btn-submit {
    background: linear-gradient(135deg, #1cc88a, #13855c);
    color: #fff;
}
.btn-submit:hover {
    transform: scale(1.05);
}

.quiz-result {
    text-align: center;
    padding: 40px 20px;
}
.result-icon {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 25px;
}
.result-icon i {
    font-size: 3rem;
    color: #fff;
}
.result-icon.success { background: linear-gradient(135deg, #1cc88a, #13855c); }
.result-icon.warning { background: linear-gradient(135deg, #f39c12, #d68910); }
.result-icon.danger { background: linear-gradient(135deg, #e74a3b, #c0392b); }

.quiz-result h2 {
    color: #2d3748;
    margin-bottom: 25px;
}
.result-score {
    margin-bottom: 30px;
}
.score-value {
    display: block;
    font-size: 4rem;
    font-weight: 700;
    color: #1cc88a;
}
.score-label {
    color: #858796;
    font-size: 1rem;
}
.result-stats {
    display: flex;
    justify-content: center;
    gap: 40px;
    margin-bottom: 30px;
}
.result-stats .stat {
    text-align: center;
}
.stat-value {
    display: block;
    font-size: 1.5rem;
    font-weight: 600;
    color: #2d3748;
}
.stat-label {
    color: #858796;
    font-size: 0.85rem;
}
.btn-result {
    background: linear-gradient(135deg, #1cc88a, #13855c);
    color: #fff;
    border: none;
    padding: 12px 30px;
    border-radius: 8px;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
}
.btn-result:hover {
    transform: scale(1.05);
}

@media (max-width: 768px) {
    .quiz-card {
        flex-direction: column;
        gap: 20px;
        text-align: center;
    }
    .quiz-info {
        flex-direction: column;
    }
    .quiz-meta {
        justify-content: center;
    }
    .question-navigation {
        flex-wrap: wrap;
        gap: 15px;
    }
    .result-stats {
        flex-direction: column;
        gap: 20px;
    }
}
</style>

</main>

<footer style="background: #fff; padding: 20px 30px; margin-left: var(--sidebar-width); border-top: 1px solid #e3e6f0; transition: margin-left 0.3s ease;">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
        <p style="margin: 0; color: var(--secondary-color); font-size: 0.85rem;">
            This project is made by YUG GUPTA
        </p>
    </div>
</footer>

<script src="js/jquery.js"></script>
<script src="js/bootstrap.min.js"></script>

<style>
@media (max-width: 768px) {
    footer { margin-left: 0 !important; }
}
</style>

</body>
</html>
