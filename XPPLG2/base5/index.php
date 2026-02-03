<?php
// include = ambil file php, dari mulai varibale
// sampai outputnya

include 'db.php';

// DIGUNAKAN untuk menagnbil data yang di perintahkan
$data = mysqli_query(
    $db_connect,
    "SELECT * FROM jadwal"
    
);

?>

<html>
<head>
</head>
<body>
    <h1>daftar guru</h1>
    <a href="tambah.php">Tambah Data</a>
    <table border = 1>
        <tr>
            <th>No</th>
            <th>Mapel</th>
            <th>Namaguru</th>
            <th>Hari</th>
        </tr>
        <?php
        foreach ($data as $x){
            ?>
            <tr>
                <td><?= $x["no"]?></td>
                <td><?= $x["mapel"]?></td>
                <td><?= $x["namaguru"]?></td>
                <td><?= $x["hari"]?></td>
            </tr>
            <?php
        };
        ?>
    </table> 
</body>
</html>