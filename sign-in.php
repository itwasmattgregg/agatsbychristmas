<?php
$servername = "localhost";
$username = "rsvp";
$password = "tatter";
$dbname = "guest_list";

$email = $_POST['email'];

conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 

$query = mysqli_query($conn, "SELECT * FROM guest_list WHERE email='".$email."'");

if(mysqli_num_rows($query) > 0){

    echo "True";
}else{
		echo "False";
	}
$conn->close();
?>