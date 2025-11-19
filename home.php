<?php
    include("loginCheck.php");
    include("userInfo.php");
    // number of messages
    $q = "SELECT * FROM `messages` WHERE s_number ='$sNumber' and status='pending' and j_request='WAITING' and r_from = 'EMPLOYER' "; 
      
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
   
  
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <title>Home | NoDegreeNoProb</title>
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



/* @import url("https://fonts.googleapis.com/css2?family=Roboto+Mono&display=swap");

* {
  box-sizing: border-box;
} */

/* body {
  background-color: #8e44ad;
  color: #fff;
  font-family: "Roboto Mono", sans-serif;
  display: flex;
  align-items: center;
  justify-content: center;
  height: 100vh;
  overflow: hidden;
  margin: 0;
} */

.counter-container {
  display: flex;
  flex-direction: column;
  justify-content: center;
  text-align: center;
  margin: 30px 50px;
}

.counter {
  font-size: 30px;
  margin-top: 10px;
}

@media (max-width: 580px) {
  body {
    flex-direction: column;
  }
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



    <div class="bg-secondary " style="margin-top:80px" >
      <marquee class="mt-1 fw-bold text-light" width="100%" direction="left" height="30px" >
        The mission of the No degree No problem is to empower individuals without formal education by connecting them to meaningful employment opportunities, helping them achieve financial stability, and fostering inclusive economic growth.    
      </marquee>
    </div>
    

<div class="container-fluid ">
      <div class="row">
        <div class="col-sm-9">
                  <!-- Carousel -->
        <div id="demo" class="carousel slide " data-bs-ride="carousel" >

         <!--Indicators/dots -->
         <div class="carousel-indicators">
          <button type="button" data-bs-target="#demo" data-bs-slide-to="0" class="active"></button>
          <button type="button" data-bs-target="#demo" data-bs-slide-to="1"></button>
          <button type="button" data-bs-target="#demo" data-bs-slide-to="2"></button>
        </div> 

         <!--The slideshow/carousel -->
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="../images/car1.png" alt="Los Angeles" class="d-block" style="width:100%" height="350px">
            <!--<div class="alert alert-warning text-center">   -->
            <!--      <span class=" h6 text-center fw-bold">IF YOU HAVE THE WILL , WE HAVE THE WAY.....</span>              -->
            <!--    </div>-->
          </div>
          <div class="carousel-item">
            <img src="../images/landing_hero1.jpg" alt="Chicago" class="d-block" style="width:100%" height="350px">
            <!--<div class="alert alert-warning text-center">   -->
            <!--      <span class=" h6 text-center fw-bold">IF YOU HAVE THE WILL , WE HAVE THE WAY.....</span>              -->
            <!--    </div>-->
          </div>
          <div class="carousel-item">
            <img src="../images/care3.png" alt="New York" class="d-block" style="width:100%" height="350px">
            <!--<div class="alert alert-warning text-center">   -->
            <!--      <span class=" h6 text-center fw-bold">IF YOU HAVE THE WILL , WE HAVE THE WAY.....</span>              -->
            <!--    </div>-->
          </div>
        </div>

         <!--Left and right controls/icons -->
        <button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
          <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
          <span class="carousel-control-next-icon"></span>
        </button>
        </div>
            <!-- Carousel wrapper -->

        

        </div>

        <div class="col-sm-3   text-dark">
        <marquee width="100%" direction="up" height="350px" scrollamount="2" style="text-align: justify;">
         Our Online Job Portal is a purpose-built platform aimed at helping uneducated job seekers access a wide range of employment opportunities.<br> Understanding that formal education isn’t always a prerequisite for valuable skills, this portal is designed to cater to individuals who possess practical, hands-on abilities but may lack formal qualifications.
        </marquee>
        </div>
      </div>
    </div>

<div class="text-center mt-5 mb-4">
    <style>
        hr.new5 {
          border: 2px solid green;
          border-radius:10px;
          width:10%;
        }
    </style>
    <span class=" h4  fw-bold">IF YOU HAVE THE WILL , WE HAVE THE WAY.....</span>
    <!--<hr class="text-center">-->
</div>
<div class="container">
    
    
    <!--first row-->
    <div class="row mb-5">
        <div class="col-sm-4">
            <div class="card" >
              <img src="seeker img/houseking.jpeg" class="card-img-top" alt="..." style="height:150px">
              <div class="card-body">
                <h5 class="card-title text-center fw-bold">Housekeeing</h5>
                <!--<p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>-->
                <!--<a href="#" class="btn btn-primary">Go somewhere</a>-->
              </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card" style="width: ;">
              <img src="seeker img/delivery.jpg" class="card-img-top" alt="..." style="height:150px">
              <div class="card-body">
                <h5 class="card-title text-center fw-bold">Delivery Boy</h5>
              </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card" style="width: ;">
              <img src="seeker img/labour.jpg" class="card-img-top" alt="..." style="height:150px">
              <div class="card-body">
                <h5 class="card-title text-center fw-bold">Labours</h5>
                
              </div>
            </div>
        </div>
    </div>
    
    <!--first row-->
    <div class="row mb-5">
        <div class="col-sm-4">
            <div class="card" >
              <img src="seeker img/garden.jpg" class="card-img-top" alt="..." style="height:150px">
              <div class="card-body">
                <h5 class="card-title text-center fw-bold">Gardener</h5>
              </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card" style="width: ;">
              <img src="seeker img/gaurd.jpg" class="card-img-top" alt="..." style="height:150px">
              <div class="card-body">
                <h5 class="card-title text-center fw-bold">Security Gaurd</h5>
              </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card" style="width: ;">
              <img src="seeker img/electrician.jpg" class="card-img-top" alt="..." style="height:150px">
              <div class="card-body">
                <h5 class="card-title text-center fw-bold">Electrician</h5>
              </div>
            </div>
        </div>
    </div>
    
    
</div>

              <!-- start Footer -->
              <?php include("footer.php") ?>
              <!-- End Footer -->
      
    <script src="../assets/dist/js/bootstrap.bundle.min.js"></script>
    <script src="cheatsheet.js"></script>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script type="text/javascript"src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.2.0/mdb.min.js"></script>
    <script src="../assets/js/navbar.js"></script>
    <script src="../assets/js/main.js"></script>
    <script src="../assets/js/bootstrap.min.js"></script>
  </body>
</html>


