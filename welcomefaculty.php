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
            <div class="welcome-section">
                <h1>Welcome, <span><?php echo $fname; ?></span>!</h1>
                <p>Manage your classes, assessments, and student interactions from here.</p>
            </div>

            <div class="stats-grid">
                <div class="stat-card students">
                    <div class="stat-icon">
                        <i class="fa fa-user-graduate"></i>
                    </div>
                    <h3>Students</h3>
                    <p>Manage students</p>
                </div>

                <div class="stat-card assessment">
                    <div class="stat-icon">
                        <i class="fa fa-pencil-alt"></i>
                    </div>
                    <h3>Assessment</h3>
                    <p>Create & manage tests</p>
                </div>

                <div class="stat-card result">
                    <div class="stat-icon">
                        <i class="fa fa-file-alt"></i>
                    </div>
                    <h3>Results</h3>
                    <p>Publish scores</p>
                </div>

                <div class="stat-card query">
                    <div class="stat-icon">
                        <i class="fa fa-comments"></i>
                    </div>
                    <h3>Queries</h3>
                    <p>Student questions</p>
                </div>
            </div>

            <h3 class="section-title">
                <i class="fa fa-bolt"></i>
                Quick Actions
            </h3>
            <div class="quick-actions">
                <a href="mydetailsfaculty.php?myfid=<?php echo $userid; ?>" class="action-card profile">
                    <div class="action-icon">
                        <i class="fa fa-user"></i>
                    </div>
                    <h4>My Profile</h4>
                    <p>View your details</p>
                </a>

                <a href="viewstudentdetails.php" class="action-card students">
                    <div class="action-icon">
                        <i class="fa fa-user-graduate"></i>
                    </div>
                    <h4>Student Details</h4>
                    <p>View all students</p>
                </a>

                <a href="assessment.php" class="action-card assessment">
                    <div class="action-icon">
                        <i class="fa fa-pencil-alt"></i>
                    </div>
                    <h4>Assessment</h4>
                    <p>Manage tests</p>
                </a>

                <a href="examDetails.php" class="action-card result">
                    <div class="action-icon">
                        <i class="fa fa-file-alt"></i>
                    </div>
                    <h4>Publish Result</h4>
                    <p>Add student scores</p>
                </a>

                <a href="resultdetails.php" class="action-card result">
                    <div class="action-icon">
                        <i class="fa fa-edit"></i>
                    </div>
                    <h4>Edit Result</h4>
                    <p>Modify scores</p>
                </a>

                <a href="qureydetails.php" class="action-card query">
                    <div class="action-icon">
                        <i class="fa fa-question-circle"></i>
                    </div>
                    <h4>Student Queries</h4>
                    <p>View questions</p>
                </a>

                <a href="videos.php" class="action-card video">
                    <div class="action-icon">
                        <i class="fa fa-video"></i>
                    </div>
                    <h4>Videos</h4>
                    <p>Upload content</p>
                </a>

                <a href="managecourse.php" class="action-card course">
                    <div class="action-icon">
                        <i class="fa fa-book-open"></i>
                    </div>
                    <h4>Course Content</h4>
                    <p>Manage modules</p>
                </a>

                <a href="managequiz.php" class="action-card quiz">
                    <div class="action-icon">
                        <i class="fa fa-brain"></i>
                    </div>
                    <h4>Manage Quiz</h4>
                    <p>Create quizzes</p>
                </a>

                <a href="createliveclass.php" class="action-card live">
                    <div class="action-icon">
                        <i class="fa fa-video"></i>
                    </div>
                    <h4>Live Class</h4>
                    <p>Start session</p>
                </a>

                <a href="logoutfaculty" class="action-card logout">
                    <div class="action-icon">
                        <i class="fa fa-sign-out-alt"></i>
                    </div>
                    <h4>Logout</h4>
                    <p>Sign out</p>
                </a>
            </div>
        </div>

        <script>
            function toggleSidebar() {
                document.getElementById('adminSidebar').classList.toggle('active');
                document.querySelector('.sidebar-overlay').classList.toggle('active');
            }
        </script>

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
