<?php
    $aziSudarya = 5;
    $agung = 5;

    echo $aziSudarya + $agung . "</br>";
    echo $aziSudarya * $agung . "</br>";
    echo $aziSudarya / $agung . "</br>";
    echo $aziSudarya - $agung . "</br>";
    echo $aziSudarya % $agung . "</br>";

    //operator perbandingan
    var_dump($aziSudarya == $agung) . "</br>"; //membandingkan 2 data
    var_dump($aziSudarya === $agung) . "</br>"; //membandingkan 2 data apakah string dan integer
    var_dump($aziSudarya != $agung) . "</br>"; //5 tidak sama dengan 5
    var_dump($aziSudarya > $agung) . "</br>"; //5 tidak sama dengan 5
    var_dump($aziSudarya < $agung) . "</br>"; //5 tidak sama dengan 5

    //operator logika
    $username = "azi_sudarya";
    $password = "123";

    if($username == "azi_sudarya" && $password == "123"){
        echo "login berhasil";
    } else {
        echo "login gagal";
    }

    // $nilai = 70;

    // if ($nilai >= 70) {
    //     echo "lulus";
    // }else{
    //     echo "tidak lulus";
    // }

    // Nested IF
    $nilai = 80;
    if($nilai >= 90) {
        echo "grade a";
    }else {
        if ($nilai >= 80) {
            echo "grade b";
        }else {
            if ($nilai >= 70) {
                echo "grade c";
            }else{
                echo "grade d";
            }
        }
    }
?>