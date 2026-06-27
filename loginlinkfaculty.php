<?php
session_start();
?>

<?php
$x = $_POST[ "fid" ];
$y = $_POST[ "pass" ];

include( "database.php" );
//searching login id and password entered in $x & $y
$sql = "select * from facutlytable where FID='" . $x . "' and Pass='" . $y . "'";

$result = mysqli_query( $connect, $sql );

if ( $result->num_rows > 0 )

//session create
{
	if ( $row = $result->fetch_assoc() ) {
		$_SESSION[ "fidx" ] = $row[ "FID" ];
		$_SESSION[ "fname" ] = $row[ "FName" ];

	}
	//redirecting to welcome faculty page
	header( 'Location:welcomefaculty.php' );
} else {
	//error message if login fails
	header( "Location:facultylogin.php?error=1" );
}
$connect->close();

?>