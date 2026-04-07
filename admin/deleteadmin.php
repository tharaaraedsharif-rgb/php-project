<?php
$page_title="Delete Admin";
  include "../layout/menu.php";
  


  if(isset($_GET['id'])){
    $id = $_GET['id'];

    $sql="delete from admins where id=$id;";
    $res= $conn->query($sql);



    if($res === TRUE) {
        $_SESSION['admin']= "<div class='alert alert-success'>Admin is deletede!</div>";
       // header("location:showadmin.php");
        echo "<script> window.location.href='showadmin.php';</script>";
    }else{
        $_SESSION['admin']= "<div class='alert alert-danger'>Admin is not deletede!</div>";
       // header("location:showadmin.php");
       echo "<script> window.location.href='showadmin.php';</script>";
    }
    
  }else{
    $_SESSION['admin']= "<div class='alert alert-danger'>You should take ID!</div>";
    header("location:showadmin.php");
  }
  ob_start();

  

?>
