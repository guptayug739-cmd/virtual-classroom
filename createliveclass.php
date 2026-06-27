<?php
session_start();

if ( $_SESSION[ "fidx" ] == "" || $_SESSION[ "fidx" ] == NULL ) {
	header( 'Location:facultylogin' );
}

$userid = $_SESSION[ "fidx" ];
$fname = $_SESSION[ "fname" ];

?>
<?php include('fhead.php');  ?>
<div class="container">
	<div class="row">
		<div class="col-md-12 text-center">
			<h3> Welcome Faculty : <a href="welcomefaculty.php" ><span style="color:#FF0004"> <?php echo $fname; ?></span></h3>
			</a> 
			<h4>Create Live Class</h4>
			
			<?php
			include("database.php");
			
			// Create table if not exists with meetlink column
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
				// Add roomname column if not exists
				$resultColumns = mysqli_query($connect, "SHOW COLUMNS FROM liveclass LIKE 'roomname'");
				if(mysqli_num_rows($resultColumns) == 0) {
					mysqli_query($connect, "ALTER TABLE liveclass ADD roomname VARCHAR(100)");
				}
			}
			
			if(isset($_POST['createlive'])) {
				$classname = $_POST['classname'];
				$subject = $_POST['subject'];
				$roomname = "classroom-" . preg_replace('/[^a-zA-Z0-9]/', '', $classname) . "-" . rand(1000, 9999);
				$code = rand(100000, 999999);
				$facultyid = $userid;
				$facultyname = $fname;
				$created_at = date('Y-m-d H:i:s');
				
				$sql = "INSERT INTO liveclass (classname, subject, roomname, code, faculty_id, faculty_name, created_at, status) 
						VALUES ('$classname', '$subject', '$roomname', $code, '$facultyid', '$facultyname', '$created_at', 'active')";
				
				if(mysqli_query($connect, $sql)) {
					echo "<div class='alert alert-success'>
						<strong>Live Class Created Successfully!</strong><br>
						Class Name: $classname<br>
						Subject: $subject<br>
						<b>Class Code: <span style='font-size:24px; color:#FF0000;'>$code</span></b><br>
						Share this code with students to join the class.
						</div>";
				} else {
					echo "<div class='alert alert-danger'>Error creating class: " . mysqli_error($connect) . "</div>";
				}
			}
			
			// End active classes
			if(isset($_POST['endclass'])) {
				$classid = $_POST['classid'];
				$sql = "UPDATE liveclass SET status='ended' WHERE id=$classid";
				mysqli_query($connect, $sql);
			}
			
			// Show active classes
			$result = mysqli_query($connect, "SELECT * FROM liveclass WHERE faculty_id='$userid' AND status='active' ORDER BY created_at DESC");
			if(mysqli_num_rows($result) > 0) {
				echo "<h4>Your Active Live Classes</h4>";
				echo "<table class='table table-bordered'>";
				echo "<tr><th>Class Name</th><th>Subject</th><th>Code</th><th>Room</th><th>Created At</th><th>Action</th></tr>";
				while($row = mysqli_fetch_array($result)) {
					$classcode = $row['code'];
					$classid = $row['id'];
					echo "<tr>";
					echo "<td>".$row['classname']."</td>";
					echo "<td>".$row['subject']."</td>";
					echo "<td><strong>".$row['code']."</strong></td>";
					echo "<td>".$row['roomname']."</td>";
					echo "<td>".$row['created_at']."</td>";
					echo "<td>";
					?>
					<a href="facultyviewlive.php?code=<?php echo $classcode; ?>" target="_blank" class="btn btn-success btn-sm"><i class="fa fa-video-camera"></i> Join Video</a>
					<form method="POST" style="display:inline;">
						<input type="hidden" name="classid" value="<?php echo $classid; ?>">
						<button type="submit" name="endclass" class="btn btn-danger btn-sm">End Class</button>
					</form>
					<?php
					echo "</td>";
					echo "</tr>";
				}
				echo "</table>";
			}
			?>
			
			<div class="col-md-4 col-md-offset-4">
				<form method="POST" class="well">
					<div class="form-group">
						<label>Class Name:</label>
						<input type="text" name="classname" class="form-control" placeholder="e.g., CS-A" required>
					</div>
					<div class="form-group">
						<label>Subject:</label>
						<input type="text" name="subject" class="form-control" placeholder="e.g., Database Management" required>
					</div>
					<button type="submit" name="createlive" class="btn btn-success">Start Live Class</button>
				</form>
			</div>
			
			<br><br>
			<a href="welcomefaculty.php"><button class="btn btn-primary">Back to Dashboard</button></a>
		</div>
	</div>
	<?php include('allfoot.php');  ?>
