<?php
session_start();

if ( $_SESSION[ "sidx" ] == "" || $_SESSION[ "sidx" ] == NULL ) {
    header( 'Location:studentlogin' );
}

$userid = $_SESSION[ "sidx" ];
$userfname = $_SESSION[ "fname" ];
$sEno = $_SESSION[ "seno" ];
$userlname = $_SESSION[ "lname" ];
?>
<?php include('studenthead.php'); ?>

        <div class="admin-content">
            <div class="welcome-section">
                <h1>Welcome back, <span><?php echo $userfname . " " . $userlname; ?></span>!</h1>
                <p>Here's your learning dashboard. Access all your resources and track your progress.</p>
            </div>

            <div class="stats-grid">
                <div class="stat-card assessment">
                    <div class="stat-icon">
                        <i class="fa fa-pencil-alt"></i>
                    </div>
                    <h3>Tests</h3>
                    <p>Take assessments</p>
                </div>

                <div class="stat-card result">
                    <div class="stat-icon">
                        <i class="fa fa-chart-bar"></i>
                    </div>
                    <h3>Results</h3>
                    <p>View your scores</p>
                </div>

                <div class="stat-card query">
                    <div class="stat-icon">
                        <i class="fa fa-comments"></i>
                    </div>
                    <h3>Queries</h3>
                    <p>Ask questions</p>
                </div>

                <div class="stat-card video">
                    <div class="stat-icon">
                        <i class="fa fa-video"></i>
                    </div>
                    <h3>Videos</h3>
                    <p>E-Learning content</p>
                </div>
            </div>

            <h3 class="section-title">
                <i class="fa fa-bolt"></i>
                Quick Actions
            </h3>
            <div class="quick-actions">
                <a href="mydetailsstudent.php?myds=<?php echo $userid; ?>" class="action-card profile">
                    <div class="action-icon">
                        <i class="fa fa-user"></i>
                    </div>
                    <h4>My Profile</h4>
                    <p>View your details</p>
                </a>

                <a href="takeassessment.php?seno=<?php echo $sEno; ?>" class="action-card assessment">
                    <div class="action-icon">
                        <i class="fa fa-pencil-alt"></i>
                    </div>
                    <h4>Take Assessment</h4>
                    <p>Start a test</p>
                </a>

                <a href="viewresult.php?seno=<?php echo $sEno; ?>" class="action-card result">
                    <div class="action-icon">
                        <i class="fa fa-chart-bar"></i>
                    </div>
                    <h4>View Results</h4>
                    <p>Check your scores</p>
                </a>

                <a href="askquery.php?eid=<?php echo $userid; ?>" class="action-card query">
                    <div class="action-icon">
                        <i class="fa fa-question-circle"></i>
                    </div>
                    <h4>Ask Query</h4>
                    <p>Get help from faculty</p>
                </a>

                <a href="viewquery.php?eid=<?php echo $userid; ?>" class="action-card query">
                    <div class="action-icon">
                        <i class="fa fa-comments"></i>
                    </div>
                    <h4>My Queries</h4>
                    <p>View your questions</p>
                </a>

                <a href="viewvideos.php?eid=<?php echo $userid; ?>" class="action-card video">
                    <div class="action-icon">
                        <i class="fa fa-video"></i>
                    </div>
                    <h4>Videos</h4>
                    <p>E-Learning content</p>
                </a>

                <a href="courseview.php" class="action-card course">
                    <div class="action-icon">
                        <i class="fa fa-book-open"></i>
                    </div>
                    <h4>Course Content</h4>
                    <p>Browse modules</p>
                </a>

                <a href="quizinterface.php" class="action-card quiz">
                    <div class="action-icon">
                        <i class="fa fa-brain"></i>
                    </div>
                    <h4>Quiz Interface</h4>
                    <p>Test knowledge</p>
                </a>

                <a href="reportview.php" class="action-card report">
                    <div class="action-icon">
                        <i class="fa fa-chart-pie"></i>
                    </div>
                    <h4>Performance Report</h4>
                    <p>View analytics</p>
                </a>

                <a href="#" class="action-card live" data-toggle="modal" data-target="#joinLiveClassModal">
                    <div class="action-icon">
                        <i class="fa fa-users"></i>
                    </div>
                    <h4>Join Live Class</h4>
                    <p>Attend live sessions</p>
                </a>

                <a href="logoutstudent" class="action-card logout">
                    <div class="action-icon">
                        <i class="fa fa-sign-out-alt"></i>
                    </div>
                    <h4>Logout</h4>
                    <p>Sign out</p>
                </a>
            </div>
        </div>

        <div class="modal fade" id="joinLiveClassModal" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header" style="background: #1cc88a; color: #fff;">
                        <button type="button" class="close" data-dismiss="modal" style="color: #fff;">&times;</button>
                        <h4 class="modal-title"><i class="fa fa-video"></i> Join Live Class</h4>
                    </div>
                    <div class="modal-body">
                        <?php
                        include("database.php");
                        
                        $checkTable = mysqli_query($connect, "SHOW TABLES LIKE 'liveclass'");
                        if(mysqli_num_rows($checkTable) == 0) {
                            mysqli_query($connect, "CREATE TABLE liveclass (
                                id INT AUTO_INCREMENT PRIMARY KEY,
                                classname VARCHAR(100),
                                subject VARCHAR(100),
                                roomname VARCHAR(100),
                                code INT,
                                faculty_id VARCHAR(50),
                                faculty_name VARCHAR(100),
                                created_at DATETIME,
                                status VARCHAR(20)
                            )");
                        } else {
                            $resultColumns = mysqli_query($connect, "SHOW COLUMNS FROM liveclass LIKE 'roomname'");
                            if(mysqli_num_rows($resultColumns) == 0) {
                                mysqli_query($connect, "ALTER TABLE liveclass ADD roomname VARCHAR(100)");
                            }
                        }
                        
                        if(isset($_POST['joinclass'])) {
                            $classcode = $_POST['classcode'];
                            $result = mysqli_query($connect, "SELECT * FROM liveclass WHERE code='$classcode' AND status='active'");
                            
                            if(mysqli_num_rows($result) > 0) {
                                $row = mysqli_fetch_array($result);
                                echo "<div class='alert alert-success'>
                                    <strong>Class Found!</strong><br>
                                    Class Name: ".$row['classname']."<br>
                                    Subject: ".$row['subject']."<br>
                                    Faculty: ".$row['faculty_name']."<br><br>
                                    <a href='viewliveclass.php?code=".$classcode."' class='btn btn-success btn-lg'>Join Video Call</a>
                                    </div>";
                            } else {
                                echo "<div class='alert alert-danger'>No active class found with this code. Please check the code and try again.</div>";
                            }
                        }
                        ?>
                        <form method="POST" class="well" style="border-radius: 10px;">
                            <div class="form-group">
                                <label>Enter Class Code:</label>
                                <input type="text" name="classcode" class="form-control" placeholder="Enter 6-digit class code" required pattern="[0-9]{6}" maxlength="6" style="border-radius: 8px;">
                            </div>
                            <button type="submit" name="joinclass" class="btn btn-success btn-block" style="border-radius: 8px;">
                                <i class="fa fa-search"></i> Find Class
                            </button>
                        </form>
                    </div>
                </div>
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
