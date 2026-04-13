<?php
$servername = "localhost";
$username = "root";
$password = ""; 
$dbname = "reserverhotel";


$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$Nom = $_POST['Nom'];
$Prénom = $_POST['Prénom'];
$CIN = $_POST['CIN'];
$telephone = $_POST['telephone'];
$Email = $_POST['Email'];
$motdepasse = $_POST['motdepasse'];


$stmt = $conn->prepare("INSERT INTO client (Nom, Prénom, CIN, telephone, Email, motdpasse) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssss", $Nom, $Prénom, $CIN, $telephone, $Email, $motdepasse);

if ($stmt->execute()) {
    
    echo "<script> alert('New record created successfully!!');window.location='index.html' </script>";
    
} else {
    echo "Error: " . $stmt->error;
}


$stmt->close();
$conn->close();
?>