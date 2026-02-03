<?php include 'system.php'; ?>
<html>
    <head>
        <title>luas lingkaran</title>
    </head>
    <body>
        <h1>alas = <?= cek_data("r"); ?> </h1>
        <h2>hasil = <?= luas_lingkaran("r"); ?></h2>
        <hr>
        <form action="" method="get">
            <label>jari jari</label>
            <input type="number" name="r">
            <input type="submit" value="hasil">
        </form>
        <a href="index.php">
            <button>back</button>
        </a>
    </body>
</html>