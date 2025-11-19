<?php 
include('dbConnection.php');
//include('loginConnection.php');

session_start();

 if($_SESSION['is_login']){
  $jNumber = $_SESSION['jNumber'];
}else{
  echo "<script> location.href='../index.php'; </script>";
}

 ?>