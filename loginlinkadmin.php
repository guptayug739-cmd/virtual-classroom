<?php
session_start();
?>
<?php

$x = $_POST[ "aid" ];
$y = $_POST[ "apass" ];

include( "database.php" );
//searching login id and password entered in $x & $y
$sql = "select * from admin where Aid='" . $x . "' and Apass='" . $y . "'";

$result = mysqli_query( $connect, $sql );

if ( $result->num_rows > 0 ) {
	if ( $row = $result->fetch_assoc() ) {
		$_SESSION[ "umail" ] = $row[ "Aid" ];

	}
	//redirecting to welcome admin page
	header( 'Location:welcomeadmin.php' );
} else {
	//error message if login fails
	header( "Location:adminlogin.php?error=1" );
}
$connect->close();
?>