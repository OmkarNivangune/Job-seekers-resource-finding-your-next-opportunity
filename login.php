<?php
include("dbConnection.php");
session_start();
if(!isset($_SESSION['is_login'])){
  if(isset($_REQUEST['jNumber']) == " "){
        $jNumber = mysqli_real_escape_string($conn, trim($_REQUEST['jNumber']));
        $jPassword = mysqli_real_escape_string($conn, trim($_REQUEST['jPassword'])) ;
        // verification with login 
        $sqll = "SELECT s_number, s_pass, verified FROM  seekers WHERE s_number='".$jNumber."' AND s_pass='".$jPassword."' AND verified='YES' limit 1";
        $result = $conn->query($sqll);
        // login with out verification 
        $sqlv = "SELECT s_number, s_pass, verified FROM  seekers WHERE s_number='".$jNumber."' AND s_pass='".$jPassword."' AND verified='NO' limit 1";
          $resultv = $conn->query($sqlv);
        
        if ($result->num_rows == 1) {  
              $_SESSION['is_login'] = true;
              $_SESSION['jNumber'] = $jNumber;
            echo'<script>alert("Login Successfully")</script>';
              echo "<script> location.href='home.php'; </script>";
              exit;
          }
          elseif($resultv->num_rows == 1){
            echo'<script>alert("Wait for account verification")</script>';
            echo "<script> location.href='../login.php'; </script>";
          }
        else{
          echo'<script>alert("Enter Valid Phone Number and Password")</script>';
          echo "<script> location.href='../login.php'; </script>";
        }

  }
}else{
  echo "<script> location.href='../index.php'; </script>";
}
?>