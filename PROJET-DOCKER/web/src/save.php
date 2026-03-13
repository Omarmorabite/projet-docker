<?php
$servername = "mysql";
$username = "user";
$password = "userpassword";
$dbname = "testdb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$nom = $_POST['nom'];
$email = $_POST['email'];

$stmt = $conn->prepare("INSERT INTO users (nom,email) VALUES (?, ?)");
$stmt->bind_param("ss", $nom, $email);
$stmt->execute();
$stmt->close();
$conn->close();

header("Location: list.php");
exit;
?>