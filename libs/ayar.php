<?php
    $baglanti = mysqli_connect("localhost", "root", "", "oaa-ticaret");

    if(mysqli_connect_errno() > 0) {
        die("hata: ".mysqli_connect_errno());
    }

?>