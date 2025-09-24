<?php
// Database connection settings
$host = 'localhost'; // Database host
$user = 'root'; // Database user
$pass = ''; // Database password
$db = 'pedidos'; // Database name    
// Create a connection
$conn = new mysqli($host, $user, $pass, $db);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>