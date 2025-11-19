<?php
$db_host="localhost";
$db_user="u847383073_yashwant";
$db_password="8iabd#pt/L";
$db_name="u847383073_job_seeker";

$conn = new mysqli($db_host, $db_user, $db_password, $db_name); 

//checking connection
if($conn->connect_error){
    die("connection faild");
}
//  else{
//    echo "connect";
// }

?>