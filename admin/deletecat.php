<?php
$page_title="Delete Category";
  include "../layout/menu.php";
  if(isset($_GET['id'])){
    $id = $_GET['id'];

    $sq= "DELETE FROM `categories` WHERE id=$id";
    $res= mysqli_query($conn,$sq);



    if($res === TRUE) {
        $_SESSION['category']= "<div class='alert alert-success'>Admin is deletede!</div>";
        echo "<script> window.location.href='showcat.php';</script>";
    }else{
        $_SESSION['category']= "<div class='alert alert-danger'>Admin is not deletede!</div>";
        echo "<script> window.location.href='showcat.php';</script>";
    }
    
  }else{
    $_SESSION['category']= "<div class='alert alert-danger'>You should take ID!</div>";
    echo "<script> window.location.href='showcat.php';</script>";
  }
?>