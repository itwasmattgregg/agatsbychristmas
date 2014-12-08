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

$query = mysqli_query($conn, "SELECT * FROM guest_list WHERE email='".$email."'");

if(mysqli_num_rows($query) > 0){

    echo "Assigned";
}else{
    // do something
			$date = date('Y/m/d h:i:s', time());
			$sql = "INSERT INTO guest_list (name, email, status,created)
			VALUES ('$name', '$email', '$status', '$date')";
		  $var = array("name"=>$name, "email"=>$email, "status"=>$status);

			if ($conn->query($sql) === TRUE) {
			    echo "success";
			    echo '{"users":'.json_encode($var).'}';
			} else {
			    echo ("Error: " . $sql . "<br>" . $conn->error);
			}
		 }
		
$conn->close();
?>
