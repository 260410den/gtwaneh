<?php include 'proses.php'; ?>
<html>
    <head>
        <title>CRUD function</title>
    </head>
    <body>
        <h1>tambah sayur</h1>
        <form action="" method="get">
            <label>sayur</label>
            <input type="text" name="sayur">
            <input type="submit" name="dor" value="tambah">
        </form>
        <hr>
        <h1>daftar sayur</h1>
        <?php
        $num = 1;
        foreach(tampil() as $data){
            echo $num.". ".$data['nama']."<a href='hapus.php?nama=".$data['nama']."'>Hapus</a><br>";
            $num = $num + 1;
        }
        ?>
        
    </body>
</html>