<?php
    include("loginCheck.php");
    include("userInfo.php");
   // number of messages
   $q = "SELECT * FROM `messages` WHERE s_number ='$sNumber' and status='pending' and j_request='WAITING'  and r_from = 'EMPLOYER' "; 
      
   // Execute the query and store the result set 
   $result = mysqli_query( $conn,$q); 
     
   if ($result) 
   { 
       // it return number of rows in the table. 
         
       if (mysqli_num_rows($result)>0) 
       { 
         $Nrow = mysqli_num_rows($result);
       }else{
         $Nrow = "";
       } 
   } 

   if (isset($_REQUEST['Send'])) {
    $mName = $_REQUEST['name'];
    $mNumber = $_REQUEST['mobile'];
    $msg = $_REQUEST['msg'];

    $sql = "INSERT INTO `seeker_msg`(`s_name`, `s_number`, `msg`) VALUES ('$mName','$mNumber','$msg')";
      if($conn->query($sql) == TRUE){
      echo'<script class="text-success">alert("send msg successfully")</script>';
   }else{
   echo'<script class="text-success">alert("error")</script>';
   }
  }
 
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <title>About Us | NoDegreeNoProb</title>
      <link rel="icon" type="image/x-icon" href="../images/logoN.png">

    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    
    

<!-- Bootstrap core CSS -->
<link href="../assets/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- link for bootstrap css -->
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css" />
    <!-- style css internal -->
    <link rel="stylesheet" href="style.css" /> 
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>



    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
      rel="stylesheet"
    />
    <!-- Google Fonts -->
    <link
      href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap"
      rel="stylesheet"
    />
    <!-- MDB -->
    <link
      href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.2.0/mdb.min.css"
      rel="stylesheet"
    />
    <style>
    .navbar-nav .nav-link:hover {
  color: #f3505b !important;
}
    .dropdown-menu .dropdown-item:hover {
  color: #f3505b !important;
}
.card-img-top {
  width: 60%;
  border-radius: 50%;
  margin: 0 auto;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
}
.card1 {
  padding: 1.5em 0.5em 0.5em;
  text-align: center;
  box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
}
.card-title {
  font-weight: bold;
  font-size: 1.5em;
}
.btn-primary {
  border-radius: 2em;
  padding: 0.5em 1.5em;
}

    </style>
    
  </head>
  <body>
<nav class="navbar navbar-expand-md navbar-light fixed-top bg-light fs-5 p-3">
      <div class="container-fluid">
        <a class="navbar-brand fw-bold fs-4" href="#">
          <span class="text-danger">No</span><span class="text-success">Degree</span><span class="text-danger">No</span><span class="text-success">Prob</span> 
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavbar">
          <span class="navbar-toggler-icon"><i class="fa-solid fa-sliders"></i></span>
        </button>
        <div class="collapse navbar-collapse" id="collapsibleNavbar">
          <ul class="navbar-nav ms-left">
            <li class="nav-item">
              <a class="nav-link" href="home.php">Home</a>
            </li> 
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Job Seeker</a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="applyJob.php">Add Job Profile </a></li>
                <!-- <li><a class="dropdown-item" href="#">Post a job</a></li> -->
                <li><a class="dropdown-item" href="search_job.php">find job  </a></li>
                <!-- <li><a class="dropdown-item" href="" data-bs-toggle="modal" data-bs-target="#exampleModalFullscreenJB">Add Job Profile </a></li> -->
                <!-- <li><a class="dropdown-item" href="#">A third link</a></li> -->
              </ul>
            </li>
            
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Company</a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="About.php">About Us</a></li>
                <li><a class="dropdown-item" href="contact.php">Contact us </a></li>
                <!-- <li><a class="dropdown-item" href="#">Terms and Conditions</a></li>
                <li><a class="dropdown-item" href="#">Privacy Policy</a></li> -->
              </ul>
            </li>
          </ul>
          <div class="navbar-nav ms-auto nav-right text-center ">
            <ul class="navbar-nav ms-left"> 
                  <?php include("trans.php") ?>
            <li class="nav-item">
                
                <a class="nav-link text-primary" href="Notifications.php">
                  <i class="fa-solid fa-bell"></i><sup class="fw-bold text-danger"><?php echo $Nrow?></sup>
                </a>
              </li>
              <!-- <li class="nav-item rounded-3 fs-6 " >
                <a type="button" class="btn btn-success fw-bold mb-1 btn-sm"style="margin-right: 10px;" href="userProfile.php"> <i class="fas fa-user fa-sm me-1 fa-fw"> </i><?php echo $rName?></a>      
              </li> -->
              <li class="nav-item dropdown">  
                <a class="nav-link " href="userProfile.php"  >
                <!-- <i class="fas fa-user fa-sm me-1 fa-fw"></i><?php echo $sName?></a> -->
                  <button class="btn btn-success fw-bold mb-1 btn-sm"style="margin-right: 10px;">
                    <i class="fas fa-user fa-sm me-1 fa-fw"></i><?php echo $sName?>
                  </button>
                </a>
              </li>
              <li class="nav-item ">
                <a type="button" class="btn btn-danger mb-2 btn-sm fw-bold"style="margin-top: 8px;" href="logout.php" >Logout</a>              
              </li>
            </ul>
          </div>
        </div>
      </div>
    </nav>

<div class="container  text-dark mb-3"  style="margin-top:100px" >
    <hr style="border: 1px solid red;"   width="100%">
<h3 class="fw-bold text-center text-success">Advantages </h3>
    <div class="row ">
        <div class=" col-sm-4 mt-3">
            <p class="text-align: justify; margin:0; taxt-indent: 2rem" style="text-align: justify;">
              <strong class="text-danger h3 ">1. </strong>Finding work should not depend on having a formal education.
                Our Online Job Portal for Uneducated People is a platform designed to help those without schooling find jobs that match their skills. It connects workers with employers who need their talents, making the job search simple and fair. This platform gives them a chance to showcase their skills, connect with employers, and earn a living easily and securely. 
            </p>  
        </div>
        <div class=" col-sm-4 mt-3">
            <p class="text-align: justify; margin:0; taxt-indent: 2rem" style="text-align: justify;">
              <strong class="text-danger h3 ">2. </strong>The primary goal of this Website is to develop an intuitive, efficient, and accessible online job 
                portal for uneducated job seekers that will bridge the gap between job seekers and employers 
                in skill-based, labour-intensive industries. Additionally, the integration of UPI will simplify 
                the payment process, enabling both job seekers and employers to access premium services 
                securely and conveniently.
            </p>  
        </div>
        <div class=" col-sm-4 mt-3">
            <p class="text-align: justify; margin:0; taxt-indent: 2rem" style="text-align: justify;">
              <strong class="text-danger h3 ">3.</strong>The platform effectively connects uneducated job seekers with job opportunities, overcoming barriers like accessibility and complexity.
                <br>UPI payment integration ensures a secure and seamless experience for employers.
            <br>A step towards inclusivity in the job market, providing better livelihood opportunities for a neglected demographic.
            </p>  
        </div
    </div>
</div>
    <hr style="border: 1px solid red;"   width="100%">
</div>
      
<div class="container">
    <div class="row" >
    <h3 class="text-success text-center fw-bold mt-4">OUR TEAM</h3>
    <div class="col-sm-3">
          <div class="card1" style="width: 18rem;">
            <img src="../images/omkarrr.jpeg" class="card-img-top" alt="...">
            <div class="card-body">
              <h5 class="card-title mt-1">Yashwant Koli</h5>
              <h6 class="mt-3">Backend Developer</h6>
              <!--<p class="card-text" style=" font-size: 0.9em;">Some quick example text to build on the card title and make up the bulk of the card's content.</p>-->
            </div>
        </div>
    </div>
    <div class="col-sm-3">
          <div class="card1" style="width: 18rem;">
            <img src="../images/kb.jpeg" class="card-img-top" alt="...">
            <div class="card-body">
              <h5 class="card-title mt-1">Komal Borkar</h5>
              <h6 class="mt-3">Web Designer</h6>
              <!--<p class="card-text" style=" font-size: 0.9em;">Some quick example text to build on the card title and make up the bulk of the card's content.</p>-->
            </div>
        </div>
    </div>
    <div class="col-sm-3">
          <div class="card1" style="width: 18rem;">
            <img src="../images/yashwantt.jpeg" class="card-img-top" alt="...">
            <div class="card-body">
              <h5 class="card-title mt-1">Omakr Nivangune</h5>
              <h6 class="mt-3">Frontend Developer</h6>
              <!--<p class="card-text" style=" font-size: 0.9em;">Some quick example text to build on the card title and make up the bulk of the card's content.</p>-->
            </div>
        </div>
    </div>
    <div class="col-sm-3">
          <div class="card1" style="width: 18rem;">
            <img src="../images/kajall.jpeg" class="card-img-top" alt="...">
            <div class="card-body">
              <h5 class="card-title mt-1">Kajal Chaudhari</h5>
              <h6 class="mt-3">Frontend Developer</h6>
              <!--<p class="card-text" style=" font-size: 0.9em;">Some quick example text to build on the card title and make up the bulk of the card's content.</p>-->
            </div>
        </div>
    </div>
</div>

</div>





  <!-- start Footer -->
              <?php include("footer.php") ?>
              <!-- End Footer -->
</body>
</html>