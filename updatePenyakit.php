<?php

// Mengambil id dari parameter
$idPenyakit=$_GET['id'];

//Proses update
if(isset($_POST['update'])){

    //Mengambil data dari form
    $nmPenyakit=$_POST['nmPenyakit'];
    $keterangan=$_POST['keterangan'];
    $solusi=$_POST['solusi'];

    // proses update
    $sql = "UPDATE penyakit SET nmPenyakit='$nmPenyakit',keterangan='$keterangan',solusi='$solusi' WHERE idPenyakit='$idPenyakit'";
    if ($conn->query($sql) === TRUE) {
        header("Location:?page=penyakit");
    }
}


$sql = "SELECT * FROM penyakit WHERE idPenyakit='$idPenyakit'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>



<div class="row">
    <div class="col-sm-12">
        <form action="" method="POST">
            <div class="card border-dark">
                <div class="card">
                <div class="card-header bg-primary text-white border-dark"><strong>Update Data Penyakit</strong></div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="">Nama Penyakit</label>
                        <input type="text" class="form-control" name="nmPenyakit" value="<?php echo $row['nmPenyakit'] ?>" maxlength="100" required>
                    </div>
                    <div class="form-group">
                        <label for="">Keterangan</label>
                        <input type="text" class="form-control" name="keterangan" value="<?php echo $row['keterangan'] ?>" maxlength="200" required>
                    </div>
                    <div class="form-group">
                        <label for="">Solusi</label>
                        <input type="text" class="form-control" name="solusi" value="<?php echo $row['solusi'] ?>" maxlength="200" required>
                    </div>
                <input class="btn btn-primary" type="submit" name="update" value="Update">
                <a class="btn btn-danger" href="?page=penyakit">Batal</a>

                </div>
            </div>
        </form>
    </div>
</div>