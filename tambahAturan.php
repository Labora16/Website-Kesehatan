<?php

if(isset($_POST['simpan'])){

    // Mengambil Data Dari Form
    $nmPenyakit=$_POST['nmPenyakit'];
	
    // validasi
    $sql = "SELECT basisAturan.idAturan,basisAturan.idPenyakit,penyakit.nmPenyakit
            FROM basisAturan INNER JOIN penyakit 
            ON basisAturan.idPenyakit = penyakit.idPenyakit WHERE nmPenyakit='$nmPenyakit'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <strong>Data basis aturan tersebut sudah ada</strong>
            </div>
        <?php
    }else{

        // Mengambil Data Penyakit
        $sql = "SELECT * FROM penyakit WHERE nmPenyakit = '$nmPenyakit'";
        $result = $conn->query($sql);
        $row =$result->fetch_assoc();
        $idPenyakit = $row["idPenyakit"];

	    // Proses Simpan Basis Aturan
        $sql = "INSERT INTO basisAturan VALUES ('Null','$idPenyakit')";
        mysqli_query($conn, $sql);

        // Proses Simpan Detail Basis Aturan
        $idGejala = $_POST['$idGejala'];

        // Proses Mengambil Data Aturan
        $sql = "SELECT * FROM basisAturan ORDER BY idAturan DESC";
        $result = $conn->query($sql);
        $row =$result->fetch_assoc();
        $idAturan = $row["idAturan"];

        // Proses Simpan Detail Basis Aturan
        $jumlah = count($idGejala);
        $i = 0;
        while( $i < $jumlah ){
            $idGejalane= $idGejala[$i];
            $sql = "INSERT INTO detailBasisAturan VALUES ('$idAturan','$idGejalane')";
            mysqli_query($conn, $sql);
            $i++;
        }
        header("Location:?page=aturan");
    }
}
?>
<div class="row">
    <div class="col-sm-12">
        <form action="" method="POST" name="Form" onsubmit="return validasiForm()">
            <div class="card border-dark">
                <div class="card">
                <div class="card-header bg-primary text-white border-dark"><strong>Tambah Data Basis Aturan</strong></div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="">Nama Penyakit</label>
                        <select class="form-control chosen" data-placeholder="Pilih Nama Penyakit" name="nmPenyakit">
                            <option value=""></option>
                            <?php
                                $sql = "SELECT * FROM penyakit ORDER BY nmPenyakit ASC";
                                $result = $conn->query($sql);
                                while($row = $result->fetch_assoc()) {
                            ?>
                                <option value="<?php echo $row['nmPenyakit']; ?>"><?php echo $row['nmPenyakit']; ?></option>
                            <?php
                                }
                            ?>
                        </select>
                    </div>
                        <!-- Tabel Data Gejala - Gejala -->
                         <div class="form-group">
                            <label for="">Pilih Gejala - Gejala Berikut :</label>
                            <table class="table table-bordered">
                                <thead>
                                <tr>
                                    <th width = "30px"></th>
                                    <th width = "30px">No.</th>
                                    <th width = "700">Nama Gejala</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    $sql = "SELECT*FROM gejala ORDER BY nmGejala ASC";
                                    $result = $conn->query($sql);
                                    while($row = $result->fetch_assoc()) {
                                    ?>
                                    <tr>
                                        <td align="center"><input type="checkbox" class="check-item" name="<?php echo 'idGejala[]';?>" value="<?php echo $row['idGejala']; ?>"></td>
                                        <td align="center"><?php echo $no++; ?></td>
                                        <td><?php echo $row['nmGejala']; ?></td>
                                    </tr>
                                    <?php
                                        }
                                        $conn->close();
                                    ?>
                                </tbody>    
                            </table>
                        </div>
                <input class="btn btn-primary" type="submit" name="simpan" value="Simpan">
                <a class="btn btn-danger" href="?page=aturan">Batal</a>

                </div>
            </div>
        </form>
    </div>
</div>

<script type="text/javascript">
    function validasiForm(){
        // Validasi Nama Penyakit
        var nmPenyakit = document.forms["Form"]["nmPenyakit"].value;

        if(nmPenyakit==""){
            alert("Pilih Nama Penyakit");
            return false;
        }

        // Validasi Gejala Yang Belum Dipilih
        var checkbox=document.getElementsByName('<?php echo 'idGejala[]'; ?>');

        var isChecked=false;

        for(var i=0;i<checkbox.length;i++){
            if(checkbox[i].checked){
                isChecked = true;
                break;
            }
        }

        // Jika Belum Ada Yang Dicheck
        if(!isChecked){
            alert('Pilih Setidaknya Satu Gejala !!');
            return false;
        }

        return true;
    }

</script>


