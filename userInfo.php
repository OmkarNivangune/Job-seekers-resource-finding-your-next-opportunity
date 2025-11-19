<?php 

 $sql = "SELECT * FROM `seekers` WHERE s_number = '$jNumber'";
 $result = $conn->query($sql);
 if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    $id = $row['s_id'];
    $sName = $row['s_name'];
    $sNumber = $row['s_number'];
    $sAadhar = $row['s_aadhar'];
    $sEmail = $row['s_email'];
    $sAddress = $row['s_add'];
    $sPin = $row['s_pin'];
    $sPassword = $row['s_pass'];
 }
 ?>