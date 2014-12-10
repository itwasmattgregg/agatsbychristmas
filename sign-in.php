<?php
$servername = "localhost";
$username = "rsvp";
$password = "tatter";
$dbname = "guest_list";
	
$email = $_POST['email'];


// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 

$stmt = $conn->prepare('SELECT * FROM guest_list WHERE email= ?');

$stmt->bind_param('s', $email);

$stmt->execute();
$stmt->store_result();

    if($stmt->num_rows == 0){
    	$response = array('message'=>"Not Assigned");
		}else{
			$response = array('message'=>"success", 'id'=>$row['id'], 'name'=> $row['name'], 'email'=>$row['email'], 'status'=>$row['status'], 'item'=>$row['item']);
		}
		$stmt->close();



echo json_encode($response);	
$conn->close();
?>
