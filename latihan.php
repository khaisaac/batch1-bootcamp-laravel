<?php

// soal 1

$angka = 8;
if($angka % 2 == 0) {
    echo "genap </br>";
}else{
    echo "ganjil </br>";
}

// soal 2

$umur = 18;
if($umur >= 18){
    echo "dewasa </br>";
}else{
    echo "remmaja </br>";
}

// soal 3

$total = 120000;
if($total >= 120000) {
    echo "mendapatkan diskon </br>";
}else {
    echo "tidak mendapatkan diskon </br>";
}

// soal 4

$nilai = 90;
if($nilai >= 90){
    echo "A </br>";
}else{
    if($nilai >= 80){
        echo "B";
    }else {
        if($nilai >= 70){
            echo "C";
        }else {
            echo "D";
        }
    }
}

// soal 5

$suhu = 27;
if($suhu > 35){
    echo "panas";
    }else if($suhu >= 25 && $suhu <= 34){
        echo "normal";
    }else if($suhu < 25){
        echo "dingin";
    }

?>