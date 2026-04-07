<?php
$page_title="Delete Flower";
  include "../layout/menu.php";
  if(isset($_GET['id'])){
    $id = $_GET['id'];

    $sql="DELETE FROM `flowers` WHERE id=$id;";
    $res= $conn->query($sql);



    if($res === TRUE) {
        $_SESSION['flowers']= "<div class='alert alert-success'>Flower is deleted!</div>";
        echo "<script> window.location.href='showflower.php';</script>";
    }else{
        $_SESSION['flowers']= "<div class='alert alert-danger'>Flower is not deletede!</div>";
        echo "<script> window.location.href='showflower.php';</script>";
    }
    
  }else{
    $_SESSION['flowers']= "<div class='alert alert-danger'>You should take ID!</div>";
    echo "<script> window.location.href='showflower.php';</script>";
  }
?>