<?php include 'system.php'; //include = mencegah app berjalan jika ada error ?>
<?php //require = mau m=error atau engga tetep jalan appnnya ?>
<html>
    <head>
        <title>luas segitiga</title>
    </head>
    <body>
        <h1>alas = <?= cek_data("alas"); ?> </h1>
        <h1>tinggi = <?= cek_data("tinggi"); ?> </h1>
        <h2>hasil = <?= luas_segitiga("alas", "tinggi"); ?></h2>
        <hr>
        <form action="" method="get">
            <label>alas</label>
            <input type="number" name="alas">
            <label>tinggi</label>
            <input type="number" name="tinggi">
            <input type="submit" value="hasil">
        </form>
        <a href="index.php">
            <button>back</button>
        </a>
    </body>
</html>