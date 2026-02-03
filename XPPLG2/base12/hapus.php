<?php 

include 'proses.php';

function hapus($data){
    $query = "DELETE FROM sayur WHERE nama = '$data'";
    mysqli_query(db(), $query);
}

hapus(cek_data("nama"));
header("location:index.php");
?>