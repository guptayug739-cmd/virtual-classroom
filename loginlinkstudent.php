<?php
session_start();
?>

<?php
$x = $_POST[ "sid" ];
$y = $_POST[ "pass" ];

include( "database.php" );
//searching login id and password entered in $x & $y
$sql = "select * from studenttable where Eid='" . $x . "' and Pass='" . $y . "'";

$result = mysqli_query( $connect, $sql );

if ( $result->num_rows > 0 )

//session create
{
	if ( $row = $result->fetch_assoc() ) {
		$_SESSION[ "sidx" ] = $row[ "Eid" ];
		$_SESSION[ "fname" ] = $row[ "FName" ];
		$_SESSION[ "lname" ] = $row[ "LName" ];
		$_SESSION[ "seno" ] = $row[ "Eno" ];

	} //redirecting to welcome student page
	header( 'Location:welcomestudent.php' );

} else {
	//error message if login fails
	header( "Location:studentlogin.php?error=1" );
}
//close the connection
$connect->close();

?>