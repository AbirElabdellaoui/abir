<?php 

$host="localhost";
$user="root";
$pass="";
$db="reserverhotel";
$conn=new mysqli($host,$user,$pass,$db);
if($conn->connect_error){
    echo "Failed to connect DB".$conn->connect_error;
}

if(isset($_POST['submit'])){
    $Nom=$_POST['Nom'];
    $motdpasse=$_POST['motdpasse'];
   

    $sql="SELECT * FROM client WHERE Nom=? AND motdpasse=?";
    $stmt=$conn->prepare($sql);
    $stmt->bind_param("ss", $Nom, $motdpasse);
    $stmt->execute();
    $result=$stmt->get_result();

    if($result->num_rows > 0){
        session_start();
        $row=$result->fetch_assoc();
        $_SESSION['Nom']=$row['Email'];
        header('location:booking.html');
        exit();
    }
    else{

        echo "<script> alert('incorrect name or password !!');window.location='index.html' </script>";

        
    }
}
?>
