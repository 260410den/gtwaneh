<?php

function db(){
    global $koneksi;
    $koneksi = mysqli_connect(
        "localhost",
        "root",
        "root",
        "vegan"
    );
    return $koneksi;
}


function tambah($data){
    $query = "INSERT INTO sayur VALUES('$data')";
    mysqli_query(db(),$query);
}

function tampil(){
    $query = "SELECT * FROM sayur";
    $source = mysqli_query(db(), $query);
    return $source;
}

function cek_data($data){
    if(isset($_GET[$data]) == true){
        if($_GET[$data] == NULL){
            return 0;
        }else{
            return $_GET[$data];
        }
    }else{
        return 0;
    }
}

if (cek_data("dor") == "tambah"){
    tambah(cek_data("sayur"));
}
// jika data dari dor sama dengan tambah
// panggil tambah (cek_data(sayur))

?>