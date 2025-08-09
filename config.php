<?php
// eror_reporting(E_ERROR);
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dbsistem";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check Connection
if ($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}

?>