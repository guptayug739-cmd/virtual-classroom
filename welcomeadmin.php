<?php
session_start();

if ( $_SESSION[ "umail" ] == "" || $_SESSION[ "umail" ] == NULL ) {
	header( 'Location:AdminLogin.php' );
}
$userid = $_SESSION[ "umail" ];

include('database.php');

$studentCount = 0;
$facultyCount = 0;
$guestCount = 0;

$sql = "SELECT COUNT(*) as count FROM studenttable";
$result = mysqli_query($connect, $sql);
if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $studentCount = $row['count'];
}

$sql = "SELECT COUNT(*) as count FROM facutlytable";
$result = mysqli_query($connect, $sql);
if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $facultyCount = $row['count'];
}

$sql = "SELECT COUNT(*) as count FROM guest";
$result = mysqli_query($connect, $sql);
if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $guestCount = $row['count'];
}
?>
<!DOCTYPE HTML>
<?php include('adminhead.php'); ?>

        <div class="admin-content">
            <!-- Welcome Section -->
            <div class="welcome-section" style="margin-bottom: 30px;">
                <h1 style="font-size: 1.8rem; color: #2d3748; margin-bottom: 8px;">
                    Welcome back, <span style="color: var(--primary-color);">Admin</span>!
                </h1>
                <p style="color: var(--secondary-color); margin: 0;">
                    Here's what's happening with your virtual classroom today.
                </p>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card students">
                    <div class="stat-icon">
                        <i class="fa fa-user-graduate"></i>
                    </div>
                    <h3><?php echo $studentCount; ?></h3>
                    <p>Total Students</p>
                    <span class="stat-trend up">
                        <i class="fa fa-arrow-up"></i> Active
                    </span>
                </div>

                <div class="stat-card faculty">
                    <div class="stat-icon">
                        <i class="fa fa-chalkboard-teacher"></i>
                    </div>
                    <h3><?php echo $facultyCount; ?></h3>
                    <p>Total Faculty</p>
                    <span class="stat-trend up">
                        <i class="fa fa-arrow-up"></i> Active
                    </span>
                </div>

                <div class="stat-card guest">
                    <div class="stat-icon">
                        <i class="fa fa-user-friends"></i>
                    </div>
                    <h3><?php echo $guestCount; ?></h3>
                    <p>Total Guests</p>
                    <span class="stat-trend up">
                        <i class="fa fa-arrow-up"></i> Active
                    </span>
                </div>

                <div class="stat-card revenue">
                    <div class="stat-icon">
                        <i class="fa fa-video"></i>
                    </div>
                    <h3><?php echo $studentCount + $facultyCount + $guestCount; ?></h3>
                    <p>Total Users</p>
                    <span class="stat-trend up">
                        <i class="fa fa-check"></i> Online
                    </span>
                </div>
            </div>

            <!-- Quick Actions -->
            <h3 class="section-title">
                <i class="fa fa-bolt"></i>
                Quick Actions
            </h3>
            <div class="quick-actions">
                <a href="studentdetails" class="action-card students">
                    <div class="action-icon">
                        <i class="fa fa-users"></i>
                    </div>
                    <h4>Student Details</h4>
                    <p>Manage student accounts</p>
                </a>

                <a href="facultydetails" class="action-card faculty">
                    <div class="action-icon">
                        <i class="fa fa-chalkboard-teacher"></i>
                    </div>
                    <h4>Faculty Details</h4>
                    <p>Manage faculty members</p>
                </a>

                <a href="guestdetails" class="action-card guest">
                    <div class="action-icon">
                        <i class="fa fa-user-friends"></i>
                    </div>
                    <h4>Guest Details</h4>
                    <p>Manage guest access</p>
                </a>

                <a href="logoutadmin" class="action-card logout">
                    <div class="action-icon">
                        <i class="fa fa-sign-out-alt"></i>
                    </div>
                    <h4>Logout</h4>
                    <p>Sign out from admin</p>
                </a>
            </div>
        </div>

        <script>
            function toggleSidebar() {
                document.getElementById('adminSidebar').classList.toggle('active');
                document.querySelector('.sidebar-overlay').classList.toggle('active');
            }
        </script>

<?php include('footadmin.php'); ?>
