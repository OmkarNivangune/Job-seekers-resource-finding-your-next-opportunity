<?php
    include("loginCheck.php");
    include("userInfo.php");
    // define('TITLE', 'user Profile');
define('PAGE', 'job Profiles');
    // if(isset($_REQUEST['rUpdate'])){
    //   $rPassword=$_REQUEST['rPassword'];

    //   $sql = "UPDATE users SET u_pass = '$rPassword' WHERE u_number='$rNumber'";
    // if ($conn->query($sql) == TRUE) {
    //   echo'<script>alert("Password Updated Successfully...")</script>';
    // }else{
      

    // }
  //}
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

  // delete job profile 
  if (isset($_REQUEST['sReject'])) {
    $jId =$_REQUEST['jId'];
    $ssNumber =$_REQUEST['eNumber'];
    $sqld = "DELETE FROM `job_profiles` WHERE `l_id`='$jId' and `l_number`= '$ssNumber'";
    $result= mysqli_query($conn,$sqld);
    if ($result) {
      echo'<script>alert("Remove job Profile Successfully..!")</script>';
    }
  }

?>

<!-- echo "<script> location.href='editProfile.php'; </script>"; -->
<!DOCTYPE html>
<html lang="en">
  <head>
    <title>User Profile</title>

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
    .navbar-nav .nav-link:hover {
  color: #f3505b !important;
}
.dropdown-menu .dropdown-item:hover {
  color: #f3505b !important;
}
/* sidebar */
    .nav a:hover {
  color: #f26571 !important;
}
.nav a{
  color:black;
}
.nav .active {
  color: white;
  background-color: #DC3545;
  width: 100%;
  border-radius: 5%;
  font-weight:bold;

  /* height:35; */
}


.profile-image {
  width: 90px;
  height: 90px;
  border-radius: 50%;
  background: rgb(221,204,255);
  font-size: 30px;
  color: black;
  font-weight:bold;
  text-align: center;
  line-height: 90px;
  margin: 10px 0;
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
                <a type="button" class="btn btn-success fw-bold mb-1 btn-sm"style="margin-right: 10px;" href="userProfile.php"> <i class="fas fa-user fa-sm me-1 fa-fw"> </i><?php echo $sName?></a>      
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


  
    
 <!-- Side Bar -->
 <div class="container-fluid mb-5 " style="margin-top:40px;">
    <div class="row">
      <nav class=" col-sm-2 navbar-light bg-light sidebar py-5 d-print-none">
        <div class="sidebar-sticky">
        <ul class="nav flex-column">
          <li class="nav-item">
            <a class="nav-link <?php if(PAGE == 'userProfile') { echo 'active'; } ?> " href="userProfile.php">
              <i class="fas fa-user me-2"></i> 
              Profile <span class="sr-only">(current)</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?php if(PAGE == 'job Profiles') { echo 'active'; } ?> " href="jobProfiles.php">
              </i> <i class="fa-solid fa-id-card me-2"></i>
              Job Profiles
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?php if(PAGE == 'job Applied') { echo 'active'; } ?> " href="AppliedJob.php">
            <i class="fa-sharp fa-solid fa-file-import me-2"></i>
              Applied Jobs 
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?php if(PAGE == 'Notifications') { echo 'active'; } ?> " href="Notifications.php">
            <i class="fa-solid fa-bell me-2"></i>
              Notifications <sup class="fw-bold text-danger" ><?php echo $Nrow?></sup>
            </a>
          </li>
          <li class="nav-item">
          <a class="nav-link <?php if(PAGE == 'history') { echo 'active'; } ?> " href="jobHistory.php">
          <i class="fa-sharp fa-solid fa-clock-rotate-left me-1"></i> 
            Job History  
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link  " href="userProfile.php">
              <i class="fas fa-sign-out-alt me-1"></i>
              Logout
            </a>
          </li>
        </ul>
        </div>
      </nav>
      <div class="col-lg-10 col-md-10" style="margin-top:60px" >
      <!-- <h4 class="text-center fw-bold text-success">Job Profiles</h4> <hr> -->
        <div class="row ">
                <?PHP
                  $sql = "select * from job_profiles where l_name like '%$sName%' ";
                  $result = mysqli_query($conn,$sql);
                  if(mysqli_num_rows($result) > 0){
                      
                      
                      while($row = mysqli_fetch_assoc($result)){
                ?>
                  <div class="col-lg-6 col-md-4 col-12 mb-4">
                    <div class="card bg-light" style="">
                      <div class="card-body">
                        <?php 
  
                          // Full name of the user 
                          $user_full_name = $row['l_name']; 
                          
                          $full_name_arr = explode(" ", $user_full_name); 
                          $full_name_arr_end = end($full_name_arr); 
                          $firstWord = !empty($full_name_arr[0])?$full_name_arr[0]:''; 
                          $lastWord = !empty($full_name_arr_end[0])?$full_name_arr_end[0]:''; 
                          $charF = !empty(mb_substr($firstWord, 0, 1))?mb_substr($firstWord, 0, 1):''; 
                          $charL = !empty(mb_substr($lastWord, 0, 1))?mb_substr($lastWord, 0, 1):''; 
                          $shortChar = $charF.$charL; 
                        
                        ?>
                        <style>
                          .profile-image {
                            width: 70px;
                            height: 70px;
                            border-radius: 50%;
                            background: rgb(221,204,255);
                            font-size: 35px;
                            color: black;
                            font-weight:bold;
                            text-align: center;
                            line-height: 70px;
                            /* margin: px 0; */
                          }
                        </style>
                        <div class="row mb-3">
                          
                          <div class="col-lg-5 col-md-4 col-12 ">
                            <strong class=" text-danger"><?php echo strtoupper($row['l_name']) ?></strong><br>
                            <small>Contact :</small><small class="fw-bold"><?php echo $row['l_number']?></small> <br>
                            <!-- <small>Job Type : </small><small class="fw-bold"><?php echo $row['l_jtype']?></small><br>
                            <small>Organisation Type :</small> <small class="fw-bold"><?php echo $row['l_otype']?></small><br> -->
                            
                          </div>
                          <div class="col-lg-1 col-md-4 col-12 ">
                            <div class="d-flex" style="height: 60px;">
                              <div class="vr"></div>
                            </div>
                          </div>
                          <div class="col-lg-6 col-md-4 col-12 ">
                            <!-- <small>Servent Name : </small><small class="fw-bold"><?php echo strtoupper($row['l_name']) ?></small><br>
                            <small>Contact Num : </small><small class="fw-bold"><?php echo $row['l_number']?></small> <br> -->
                            <small>Job Type : </small><small class="fw-bold"><?php echo $row['l_jtype']?></small><br>
                            <small>Organisation Type :</small> <small class="fw-bold"><?php echo $row['l_otype']?></small><br>
                            
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-lg-3 col-md-4 col-12">
                            Job Role <br> <strong><?php echo $row['l_jrolel'] ?></strong>
                          </div>
                          <div class="col-lg-1 col-md-4 col-12 ">
                            <div class="d-flex" style="height: 65px;">
                              <div class="vr"></div>
                            </div>          
                          </div>          
                          <div class="col-lg-4 col-md-4 col-12 ">
                            Salary Expectation  <br> <strong><?php echo $row['l_sexp']?> <?php echo $row['l_pay']?> ₹</strong>
                          </div>
                          <div class="col-lg-1 col-md-4 col-12 ">
                            <div class="d-flex" style="height: 65px;">
                              <div class="vr"></div>
                            </div>     
                          </div> 
                          <div class="col-lg-3 col-md-4 col-12 ">
                            available time <br> <small class="fw-bold"><?php echo $row['l_tstart']?> To <?php echo $row['l_tend']?></small> 
                          </div>    
                        </div>
                        <hr>
                          
                        <form action="" method="post">
                          <input type="text" name="jId" value="<?php echo $row['l_id']?>" hidden >
                          <input type="text" name="eNumber" value="<?php echo $row['l_number']?>" hidden >
                          <div class="row">
                          <div class="col-sm-12">
                              
                              <?php
                                if ($row['status']=='YES') {
                                  echo'<button class="btn btn-success btn-sm" name="" style="width: 100%;" disabled><strong>Active</strong></button>';
                                }else{
                                  echo'<button class="btn btn-warning btn-sm disabled" name="" style="width: 100%;" ><strong>Inactive</strong></button>';
                                }
                              ?>
                            </div>
                            
                          </div>
                          </form>

                      </div>
                    </div>
                  </div>
                <?php 
                }
                }else {
                  echo'<div class="alert alert-danger mt-2 fw-bold text-center" role="alert">no job profile added </div>';
                    // echo'';
                  }
                ?>
        </div>
      </div>
    </div>
  </div>






<div class="" style="margin-top:;">

</div>

        
        
        
        <!-- <?php echo $id?>
        <?php echo $sName?>
        <?php echo $rNumber?>
        <?php echo $rAadhar?>
        <?php echo $rEmail?>
        <?php echo $rAddress?>
        <?php echo $rPin?>
        <?php echo $rPassword?> -->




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


