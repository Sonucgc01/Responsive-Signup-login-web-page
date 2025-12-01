<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "sonudb";

$conn = new mysqli($servername, $username, $password, $database);

$email = $_POST['email'];
$pass = $_POST['password'];

$sql = "SELECT * FROM users WHERE email='$email' AND password='$pass'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "Login Successful";
} else {
    echo "Invalid Email or Password";
}
?>

