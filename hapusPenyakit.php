<?php
// Mengambil id dari parameter
$idPenyakit=$_GET['id'];

$sql = "DELETE FROM penyakit WHERE idPenyakit='$idPenyakit'";
if ($conn->query($sql) === TRUE) {
    header("Location:?page=penyakit");
}
$conn->close();
?>