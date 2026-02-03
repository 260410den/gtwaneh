<?php include 'sistim.php'?>

<html>
    <head>
        <title>zodiak</title>
    </head>
    <body>
        <!-- zodiak -->
        <!-- Aries = 21 Maret - 19 April -->
        <!-- Taurus = 20 April - 20 Mei -->
        <!-- Gemini = 21 Mei - 20 Juni -->
        <!-- Cancer = 21 Juni - 22 Juli -->
        <!-- Leo = 23 Juli - 22 Agustus -->
        <!-- Virgo = 23 Agustus - 22 September -->
        <!-- Libra = 23 September - 22 Oktober -->
        <!-- Scorpio = 23 Oktober - 21 November -->
        <!-- Sagitarius = 22 November - 21 Desember -->
        <!-- Capricorn = 22 Desember - 19 Januari -->
        <!-- Aquarius = 20 Januari - 18 Februari -->
        <!-- Pisces = 19 Februari - 20 Maret -->
        <h1>cek zodiak berdasarkan tanggal dan bulan</h1>
        <h1>zodiak : <?= $cek_bulan = cek_data("bulan"); ?></h1>
        <hr>
        <form action="" method="get">
            <label>bulan</label>
            <select name="bulan">
                <option value="1">januari</option>
                <option value="2">febuary</option>
                <option value="3">maret</option>
                <option value="4">april</option>
                <option value="5">mei</option>
                <option value="6">juli</option>
                <option value="7">juni</option>
                <option value="8">agustus</option>
                <option value="9">september</option>
                <option value="10">oktober</option>
                <option value="11">november</option>
                <option value="12">desember</option>
            </select>
            <br>
            <label>tanggal</label>
            <input type="number" name="tgl">
            <input type="submit" name="cek zodiak">
        </form>
        <a href="index.php">
            <button>reset</button>
        </a>
    </body>
</html>