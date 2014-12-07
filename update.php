<?php
$servername = "localhost";
$username = "rsvp";
$password = "tatter";
$dbname = "guest_list";

$name = $_POST['name'];
$email = $_POST['email'];
$status = $_POST['attending'];


// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 
$sql = "INSERT INTO guest_list (name, email, status,created)
			VALUES ('$name', '$email', '$status', '$date')";

			if ($conn->query($sql) === TRUE) {
			    echo "New record created successfully";
			} else {
			    echo ("Error: " . $sql . "<br>" . $conn->error);
			}
		 }
		
$conn->close();
?>