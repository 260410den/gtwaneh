<?php
function cek_data(){
    if(isset($_GET[$data]) == true){
        if($_GET[$data] == NULL){
            return "tombol suda diklick, tapi anda belom isi";
        }else{
            return $_GET[$data];
        }
    }else{
        return "anda belom mengisi dan mengklick tombol";
    }
}    
?>
<html>
    <head>
        <title> kalkulator </title>
    </head>
    <body>
        <h1><?php echo cek_data('angka1'); ?></h1>
        <hr>
        <form action="" method="get">
            <label>angka pertama</label>
            <input type="number" name="angka1">
            <input type="submit" value="cek angka">
        </form>
    </body>
</html>