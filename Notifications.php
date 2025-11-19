<?php
    include("loginCheck.php");
    include("userInfo.php");
    // define('TITLE', 'user Profile');
define('PAGE', 'Notifications');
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
  

  // reject job profile
  if (isset($_REQUEST['sReject'])) {
    $jId =$_REQUEST['jId'];
    $eeNumber =$_REQUEST['eNumber'];
    // $sqld = "DELETE FROM `messages` WHERE `j_id`='$jId' and `e_number`= '$eeNumber'";
    $sqld = "UPDATE `messages` SET `j_request`='rejected' WHERE `j_id`='$jId' and `e_number`='$eeNumber'";
    $result= mysqli_query($conn,$sqld);
    if ($result) {
      echo'<script>alert("reject this job success..!!!")</script>';
    }
  }

  // accept job profile
  if (isset($_REQUEST['sConfirmed'])) {
    $jId =$_REQUEST['jId'];
    $eeNumber =$_REQUEST['eNumber'];
    $jSdate = $_REQUEST['eJdate'];
    // $confirmed="confirmed";
    $sqlc = "UPDATE `messages` SET `status`='confirmed', `j_request`='accepted' WHERE `j_id`='$jId' and `e_number`='$eeNumber'";
    $sqlr = "UPDATE `job_profiles` SET `status`='YES' WHERE `l_id`='$jId'";
    // $sqlr = "DELETE FROM `job_profiles` WHERE `l_id`='$jId'";
    $result = mysqli_query($conn,$sqlc);
    $resultr = mysqli_query($conn,$sqlr);
    if ($result and $resultr) {
      $sqld = " UPDATE `messages` SET `j_request`='reject' WHERE `j_id`='$jId' and `status`= 'pending' and `j_sdate` = '$jSdate' ";
      $result= mysqli_query($conn,$sqld);
      if ($result) {
        echo'<script>alert("congratulation!! you got job.")</script>';
        echo'<script>location.href("AppliedJob.php")</script>';
      }
    }else{
    echo'<script>alert("Error..!")</script>';
    }
    // echo'<script>alert("update id is '.$jId.' and number is '.$eeaNumber.'")</script>';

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
                  <i class="fa-solid fa-bell"></i><sup class="fw-bold text-danger" ><?php echo $Nrow?></sup>
                </a>
              </li>
              <li class="nav-item ">  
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
              Notifications <sup class="fw-bold" ><?php echo $Nrow?></sup>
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
      <div class="col-lg-7 col-md-10 " >
          <div class="row mx-1 " style="margin-top:60px">
            <?PHP
              $sql = "SELECT * FROM messages WHERE s_number='$sNumber' and status='pending' and j_request='waiting' and r_from='EMPLOYER' ";
              //   $sql = "select * from messages where e_number=='%$eNumber%'";
                $result = mysqli_query($conn,$sql);
                if(mysqli_num_rows($result) > 0){              
                  while($row = mysqli_fetch_assoc($result)){
                    ?>
                    <!-- <div class=".col-lg-7 col-md-4 col-12 mb-4"> -->
                      <div class="alert alert-warning mt-2" role="alert">
                        
                        <div class="" style="text-align: justify;">
                                      <!-- hello <strong class="text-success"> <?php echo $sName?></strong>,<br> -->
                            <strong class="text-danger"> <?php echo $row['e_name']?></strong> is Giving opportunity to you for their available job.
                            <small>Are you interested for this Opportunity?</small><br>
                            
                        </div>
                        <!-- <strong class="text-dark">Job Details : </strong><br> -->
                                      <h4 class="card-title text-danger mt-3">job title :
                                        <strong><?php echo strtoupper($row['m_jobtitle']) ?></strong></h4>
                                      <div class="row mt-2">
                                        <div class="col-lg-5 col-md-4 col-12 ">
                                          Job Role : <strong><?php echo $row['m_jobrole'] ?></strong> 
                                        </div>
                                      
                                        <div class="col-lg-1 col-md-4 col-12 ">
                                        <div class="d-flex" style="height: 30px;">
                                          <div class="vr"></div>
                                        </div>
                                        </div>
                                        <div class="col-lg-5 col-md-4 col-12 ">
                                        <strong><?php echo $row['m_salary'] ?> :
                                        <?php echo $row['payment'] ?> ₹</strong> 
                                        </div>
                                      </div>
                                      
                                      <div class="">
                                      <small>Job Location :</small> <small class="fw-bold"><?php echo $row['m_jloc']?></small><br>
                                      <small>Job type :</small> <small class="fw-bold"><?php echo $row['m_jtype']?></small><br>
                                      
                                      <small>Organisation Type :</small> <small class="fw-bold"><?php echo $row['m_jobo']?></small><br>
                                      
                                      <small>Work Start From :</small> <span class="fw-bold">
                                         <?php echo $row['j_sdate']?>
                                      </span><small>(YYYY-MM-DD)</small><br>
                                      <small>Work Time :</small> <small class="fw-bold">
                                        <?php echo $row['m_stime']?> To <?php echo $row['m_etime']?>
                                      </small><br>
                                      <small>Name :</small> <small class="fw-bold"> <?php echo $row['e_name']?></small><br>
                                      
                                      <small>Contact Number : </small><small class="fw-bold"><?php echo $row['e_number']?></small>
                                    </div><hr>
                                    
                                    <div class="row mt-2">
                                      <div class="col-lg-3 col-md-4 col-12 mb-1 ">
                                        <form action="" method="post">
                                          <input type="text" name="jId" value="<?php echo $row['j_id']?>" hidden >
                                          <input type="text" name="eNumber" value="<?php echo $row['e_number']?>" hidden >
                                          <input type="text" name="eJdate" value="<?php echo $row['j_sdate']?>" hidden >
                                          <button class="btn btn-success btn-sm fw-bold " name="sConfirmed" style="width: 100%;"><small>Accept Job</small></button>
                                        </form>
                                      </div>
                                      <div class="col-lg-3 col-md-4 col-12 mb-1">
                                        <form action="" method="post">
                                          <input type="text" name="jId" value="<?php echo $row['j_id']?>" hidden >
                                          <input type="text" name="eNumber" value="<?php echo $row['e_number']?>" hidden >
                                          <button class="btn btn-danger btn-sm fw-bold" name="sReject" style="width: 100%;" ><small>Reject Job</small></button>
                                        </form>
                                      </div>
                                    </div>


                      </div>
                      
                    <!-- </div> -->
                    
                    <?php 
                      }
                      }else {
                        echo'<div class="alert alert-warning mt-2" role="alert">You do not have any Notice</div>';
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


