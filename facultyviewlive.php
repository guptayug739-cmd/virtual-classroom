<?php
session_start();

if ( $_SESSION[ "fidx" ] == "" || $_SESSION[ "fidx" ] == NULL ) {
	header( 'Location:facultylogin' );
}

$userid = $_SESSION[ "fidx" ];
$userfname = $_SESSION[ "fname" ];

$code = $_GET['code'];

include("database.php");

$result = mysqli_query($connect, "SELECT * FROM liveclass WHERE code='$code' AND faculty_id='$userid' AND status='active'");

if(mysqli_num_rows($result) == 0) {
	echo "<script>alert('Class not found or has ended'); window.location='welcomefaculty.php';</script>";
	exit;
}

$row = mysqli_fetch_array($result);
$roomname = $row['roomname'];

if(empty($roomname)) {
	echo "<script>alert('No live class available.'); window.location='welcomefaculty.php';</script>";
	exit;
}
?>
<?php include('fhead.php'); ?>

<div class="container">
	<div class="row">
		<div class="col-md-12 text-center">
			<h3><i class="fa fa-video-camera"></i> Live Class - <?php echo $row['classname']; ?></h3>
			
			<div class="well" style="max-width: 600px; margin: 0 auto;">
				<p><strong>Subject:</strong> <?php echo $row['subject']; ?></p>
				<p><strong>Class Code:</strong> <?php echo $row['code']; ?></p>
				<p><strong>Started at:</strong> <?php echo $row['created_at']; ?></p>
			</div>
			
			<br>
			
			<div class="embed-responsive embed-responsive-16by9" style="border: 3px solid #337ab7; border-radius: 8px; overflow: hidden;">
				<iframe id="jitsiFrame" 
					src="https://meet.jit.si/<?php echo $roomname; ?>#config.prejoinPageEnabled=false" 
					allow="camera; microphone; fullscreen; display-capture" 
					style="width: 100%; height: 100%; border: 0;">
				</iframe>
			</div>
			
			<br><br>
			<div class="alert alert-success">
				<h4><i class="fa fa-video-camera"></i> You are hosting this live class</h4>
				<p>Share the class code <strong><?php echo $code; ?></strong> with your students to join.</p>
			</div>
			
			<br>
			<a href="createliveclass.php"><button class="btn btn-primary">Back to Live Class</button></a>
		</div>
	</div>
	<?php include('allfoot.php'); ?>
</div>
