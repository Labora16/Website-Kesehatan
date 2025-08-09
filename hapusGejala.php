<?php
// Mengambil id dari parameter
$idGejala=$_GET['id'];

$sql = "DELETE FROM gejala WHERE idGejala='$idGejala'";
if ($conn->query($sql) === TRUE) {
    header("Location:?page=gejala");
}
$conn->close();
?>