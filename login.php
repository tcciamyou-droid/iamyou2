<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "esv";
$email=$_POST["email"];
$senha=$_POST["senha"];

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM usuarios WHERE email='$email' and senha ='$senha'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
    echo "id: " . $row["id"]. " - Name: " . $row["nome"]. " " . $row["email"]. "<br>";
    $_SESSION["nomeusuario"]=$row["nome"];
    $_SESSION["idusuario"]=$row["id"];
    header('Location:esv3.php');

  }
} else {
  echo "0 results";
}
$conn->close();
?>