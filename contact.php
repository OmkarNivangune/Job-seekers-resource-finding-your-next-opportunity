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
    <title>Contact | NoDegreeNoProb</title>
      <link rel="icon" type="image/x-icon" href="../images/logo.jpg">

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

.right_conatct_social_icon{
     background: linear-gradient(to top right, #1325e8 -5%, #8f10b7 100%);
}
.contact_us{
    /* background-color: #f1f1f1; */
    /* padding: 120px 0px; */
}

.contact_inner{
    background-color: #fff;
    position: relative;
    box-shadow: 20px 22px 44px #cccc;
    border-radius: 25px;
}
.contact_field{
    padding: 60px 340px 90px 100px;
}
.right_conatct_social_icon{
    height: 100%;
}

.contact_field h3{
   color: #000;
    font-size: 40px;
    letter-spacing: 1px;
    font-weight: 600;
    margin-bottom: 10px
}
.contact_field p{
    color: #000;
    font-size: 13px;
    font-weight: 400;
    letter-spacing: 1px;
    margin-bottom: 35px;
}
.contact_field .form-control{
    border-radius: 0px;
    border: none;
    border-bottom: 1px solid #ccc;
}
.contact_field .form-control:focus{
    box-shadow: none;
    outline: none;
    border-bottom: 2px solid #1325e8;
}
.contact_field .form-control::placeholder{
    font-size: 13px;
    letter-spacing: 1px;
}

.contact_info_sec {
    color:white;
    position: absolute;
    background-color: #2d2d2d;
    right: 1px;
    top: 18%;
    height: 340px;
    width: 340px;
    padding: 40px;
    border-radius: 25px 0 0 25px;
}
.contact_info_sec h4{
    letter-spacing: 1px;
    padding-bottom: 15px;
}

.info_single{
    margin: 30px 0px;
}
.info_single i{
    margin-right: 15px;
}
.info_single span{
    font-size: 14px;
    letter-spacing: 1px;
}

button.contact_form_submit {
    background: linear-gradient(to top right, #1325e8 -5%, #8f10b7 100%);
    border: none;
    color: #fff;
    padding: 10px 15px;
    width: 100%;
    margin-top: 25px;
    border-radius: 35px;
    cursor: pointer;
    font-size: 14px;
    letter-spacing: 2px;
}
.socil_item_inner li{
    list-style: none;
}
.socil_item_inner li a{
    color: #fff;
    margin: 0px 15px;
    font-size: 14px;
}
.socil_item_inner{
    padding-bottom: 10px;
}

.map_sec{
    padding: 50px 0px;
}
.map_inner h4, .map_inner p{
    color: #000;
    text-align: center
}
.map_inner p{
    font-size: 13px;
}
.map_bind{
   margin-top: 50px;
    border-radius: 30px;
    overflow: hidden;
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


    <div class="container bg-secondarymt-1 fw-bold text-dark mb-3"  style="margin-top:90px" >
      <a style="" href="home.php">Home</a> || <a href="servents.php">Contact Us</a>
    </div>


<!-- contact  -->
<section class="contact_us mt-3">
        <div class="container">
            <div class="row">
                <div class="card col-md-10 offset-md-1">
                    <div class="contact_inner">
                        <div class="row">
                            <div class="col-md-10">
                                <div class="contact_form_inner">
                                    <div class="contact_field">
                                      <!-- <div class="card "> 
                                        <div class="px-5 my-5 "> -->
                                        <h3>Contatc Us</h3>
                                        <p>Feel Free to contact us any time. We will get back to you as soon as we can!.</p>
                                        <form action="" method="post">
                                          <input type="text" class="form-control form-group" value="<?php echo $sName ?>" name="name" style="background-color:white" readonly />
                                          <input type="text" class="form-control form-group " value="<?php echo $sNumber ?>" name="mobile"  style="background-color:white" readonly />
                                          <textarea class="form-control form-group" name="msg" placeholder="Any Query ?" required></textarea>
                                          <button class="contact_form_submit" name="Send">Send</button>
                                        </form>
                                        <!-- </div>
                                        </div> -->
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="right_conatct_social_icon d-flex align-items-end">
                                   <div class="socil_item_inner d-flex">
                                      <li><a href="#"><i class="fab fa-facebook-square"></i></a></li>
                                      <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                      <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                   </div>
                                </div>
                            </div>
                        </div>
                        <div class="contact_info_sec">
                            <h4>Contact Info</h4>
                            <div class="d-flex info_single align-items-center">
                                <i class="fas fa-headset"></i>
                                <span>+91 8009 054294</span>
                            </div>
                            <div class="d-flex info_single align-items-center">
                                <i class="fas fa-envelope-open-text"></i>
                                <span>nodegreenoprob2024@gmail.com</span>
                            </div>
                            <div class="d-flex info_single align-items-center">
                                <i class="fas fa-map-marked-alt"></i>
                                <span>10.4k+ best employeers and 20k+ Servents with us</span>
                            </div>
            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    

    <!-- <section class="map_sec">
        <div class="container">
            <div class="row">
                <div class="col-md-10 offset-md-1">
                    <div class="map_inner">
                        <h4>Find Us on Google Map</h4> -->
                        <!-- <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Tempore quo beatae quasi assumenda, expedita aliquam minima tenetur maiores neque incidunt repellat aut voluptas hic dolorem sequi ab porro, quia error.</p> -->
                        <!-- <div class="map_bind">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d303.22075425517187!2d73.93084175849125!3d18.499767267294555!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2c199befa582d%3A0x83eb02bf579a1f9a!2sOmkar%20Digital%20Lab!5e1!3m2!1sen!2sin!4v1724014848828!5m2!1sen!2sin" width="100%" height="450" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->
    

  
<!-- contact  -->

<!-- Flexbox container for aligning the toasts -->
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


