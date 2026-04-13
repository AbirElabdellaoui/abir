

<?php
$servername = "localhost";
$username = "root";
$password = ""; 
$dbname = "reserverhotel";


$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['submit'])) {
   
    $CIN = isset($_POST['CIN']) ? $_POST['CIN'] : '';
    $Date_debut = isset($_POST['Date_debut']) ? $_POST['Date_debut'] : '';
    $Date_fin = isset($_POST['Date_fin']) ? $_POST['Date_fin'] : '';
    $nomhotel = isset($_POST['nomhotel']) ? $_POST['nomhotel'] : '';
    $Type_chambre = isset($_POST['Type_chambre']) ? $_POST['Type_chambre'] : '';

   
    if (!empty($CIN) && !empty($Date_debut) && !empty($Date_fin) && !empty($nomhotel) && !empty($Type_chambre)) {
      
        $stmt = $conn->prepare("INSERT INTO reservation (CIN, Date_debut, Date_fin, nomhotel, Type_chambre) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $CIN, $Date_debut, $Date_fin, $nomhotel, $Type_chambre);

        if ($stmt->execute()) {
            echo "<script> alert('iInformation has been sent successfully');window.location='destination.html' </script>";
        } else {
            echo "Erreur: " . $stmt->error;
        }

       
        $stmt->close();
    } else {
        echo "<script> alert('All fields are required!!!');window.location='destination.html' </script>";
    }
}

$conn->close();
?>