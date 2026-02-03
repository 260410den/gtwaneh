<?php

// soper global varibale
// $_GET['namainput'] = ambil data get
// $_POST['naminput'] = ambil data post


$umur = 17;
if ($umur < 18){
    echo "tidak dapat ktp";
}else{
    echo "dapet ktp";
}

// short hand if else

$ya = ($umur < 18) ? "tidak dapat ktp" : "dapat ktp";
echo $ya

?>