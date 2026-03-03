<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarif Bus</title>
</head>
<body>
    <center>
        <h1>
            PROGRAM TARIF BUS
        </h1>

        <p>
            <form action="" method="POST">
                NAMA BUS <input type="text" name="nama"> <br>
                Jurusan <select name="jurusan" id="">
                    <option value="JAKARTA">
                        Jakarta
                    </option>
                    <option value="MEDAN">
                        Medan
                    </option>
                    <input type="submit" value="PROSES" name="proses">
                </select>
            </form>
            <?php 
               if(@$_POST['proses']){
                    $nama_bus = $_POST['nama'];
                    $jurusan = $_POST['jurusan'];
                    $jakarta = 750000;
                    $medan = 250000;

                    if ($jurusan === 'JAKARTA'){
                       $tarif = $jakarta ;
                    }else {
                       $tarif = $medan;
                    };
                    
                    echo "NAMA BUS : $nama_bus"; 
                    echo "<br/>";
                    echo "JURUSAN : $jurusan";
                    echo "<br/>";
                    echo "TARIF :  $tarif ";
               }
             ?>
        </p>
    </center>
</body>
</html>