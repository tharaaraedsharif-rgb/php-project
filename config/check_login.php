<?php

if(isset($_SESSION['login'])){

}else{
    $_SESSION['login_failed']= "login first";
    echo "<script> window.location.href='index.php';</script>";
}


?>