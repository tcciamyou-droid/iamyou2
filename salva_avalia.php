<?php
session_start();
$servername = "localhost";
$username = "rot";
$password = "";
$dbname = "esv";

$ansiedade=$_GET['na'];
$depre=$_GET['nd'];
// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "INSERT INTO resultado (id_usuario, n_ansiedade, n_depre)
VALUES ('$_SESSION ["nomeusuario"]', '$ansiedade', '$depre')";

if ($conn->query($sql) === TRUE) {
  echo "New record created successfully";
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>