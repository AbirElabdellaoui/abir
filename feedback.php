<?php

$servername = "localhost";
$username = "root";
$password = ""; 
$dbname = "reserverhotel";


$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$Name = $_POST['Name'];
$Email = $_POST['Email'];
$feedbc = $_POST['feedbc'];

$que = "INSERT INTO feedback (Name, Email, feedbc) VALUES (?, ?, ?)";


$stmt = $conn->prepare($que);

if ($stmt === false) {
    die("Error preparing the statement: " . $conn->error);
}


$stmt->bind_param("sss", $Name, $Email, $feedbc);


if ($stmt->execute()) {
    echo "<script> alert('Feedback sent successfully!!'); window.location='feedback.html'; </script>";
} else {
    echo "Error: " . $stmt->error;
}


$stmt->close();
$conn->close();
?>
