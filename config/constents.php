<?php
    session_start();
    const servsername = 'localhost';
    const username = 'root';
    const pass = '';
    const DBname = 'fproject';

    $conn = mysqli_connect(servsername,username,pass,DBname);
    if(!$conn){
        echo "Falied".mysqli_connect_error();
    }

?>