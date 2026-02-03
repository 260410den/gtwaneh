<?php include 'kalkulasi.php'; ?>
<html>
    <head>
        <title></title>
    </head>
    <body>
        <h1>celcius = <?= cek_data("celcius"); ?><span>C</span></h1>
        <h1>farenheit = <?= cek_data("farenheit"); ?><span>F</span></h1>
        <h1>kelvin = <?= cek_data("kelvin"); ?><span>K</span></h1>
        <h1>reamur = <?= cek_data("reamur"); ?><span>R</span></h1>
        <hr>
        <form action="" method="GET">
<table>
    <tr>
        <td>Celcius</td>
        <td><input type="number" name="celcius"></td>
        <td><input type="submit" name="dor" value="hitung_c"></td>
    </tr>
    <tr>
        <td>Farenheit</td>
        <td><input type="number" name="farenheit"></td>
        <td><input type="submit" name="dor" value="hitung_f"></td>
    </tr>
    <tr>
        <td>Kelvin</td>
        <td><input type="number" name="kelvin"></td>
        <td><input type="submit" name="dor" value="hitung_k"></td>
    </tr>
    <tr>
        <td>Reamur</td>
        <td><input type="number" name="reamur"></td>
        <td><input type="submit" name="dor" value="hitung_r"></td>
    </tr>
    <tr>
        <td>
            <br>        
            <a href="index.php">
                <button type="button">bersihkan</button>
            </a>
        </td>
    </tr>
</table>
</form>
    </body>
</html>
