<?php include 'system.php'; ?>
<html>
    <head>
        <title>luas persegi</title>
    </head>
    <body>
        <h1>alas = <?= cek_data("sisi1"); ?> </h1>
        <h1>tinggi = <?= cek_data("sisi2"); ?> </h1>
        <h2>hasil = <?= luas_persegi("sisi1", "sisi2"); ?></h2>
        <hr>    
        <form action="" method="get">
            <label>sisi1</label>
            <input type="number" name="sisi1">
            <label>sisi2</label>
            <input type="number" name="sisi2">
            <input type="submit" value="hasil">
        </form>
        <a href="index.php">
            <button>back</button>
        </a>
    </body>
</html>