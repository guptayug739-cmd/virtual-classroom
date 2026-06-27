<?php
session_start();

if ( $_SESSION[ "sidx" ] == "" || $_SESSION[ "sidx" ] == NULL ) {
	header( 'Location:studentlogin' );
}

$userid = $_SESSION[ "sidx" ];
$userfname = $_SESSION[ "fname" ];
$userlname = $_SESSION[ "lname" ];

$code = $_GET['code'];

include("database.php");

$result = mysqli_query($connect, "SELECT * FROM liveclass WHERE code='$code' AND status='active'");

if(mysqli_num_rows($result) == 0) {
	echo "<script>alert('Class not found or has ended'); window.location='welcomestudent.php';</script>";
	exit;
}

$row = mysqli_fetch_array($result);
$roomname = $row['roomname'];

if(empty($roomname)) {
	echo "<script>alert('No live class available. Please contact your faculty.'); window.location='welcomestudent.php';</script>";
	exit;
}
?>
<?php include('studenthead.php'); ?>

<div class="container">
	<div class="row">
		<div class="col-md-12 text-center">
			<h3><i class="fa fa-video-camera"></i> Live Class - <?php echo $row['classname']; ?></h3>
			
			<div class="well" style="max-width: 600px; margin: 0 auto;">
				<p><strong>Subject:</strong> <?php echo $row['subject']; ?></p>
				<p><strong>Faculty:</strong> <?php echo $row['faculty_name']; ?></p>
				<p><strong>Started at:</strong> <?php echo $row['created_at']; ?></p>
			</div>
			
			<br>
			
			<div class="embed-responsive embed-responsive-16by9" style="border: 3px solid #337ab7; border-radius: 8px; overflow: hidden;">
				<iframe id="jitsiFrame" 
					src="https://meet.jit.si/<?php echo $roomname; ?>#config.prejoinPageEnabled=false&config.startWithAudioMuted=true&config.startWithVideoMuted=false" 
					allow="camera; microphone; fullscreen; display-capture" 
					style="width: 100%; height: 100%; border: 0;">
				</iframe>
			</div>
			
			<br><br>
			<div class="alert alert-info">
				<h4><i class="fa fa-info-circle"></i> How to join:</h4>
				<p>1. Click "Join Meeting" when prompted</p>
				<p>2. Allow camera and microphone access</p>
				<p>3. Enter your name to join the class</p>
			</div>
			
			<br>
			<a href="welcomestudent.php"><button class="btn btn-primary">Back to Dashboard</button></a>
		</div>
	</div>
	<?php include('allfoot.php'); ?>
</div>
