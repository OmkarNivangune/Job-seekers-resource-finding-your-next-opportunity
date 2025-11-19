<?php
    include("loginCheck.php");
    include("userInfo.php");
    // define('TITLE', 'user Profile');
define('PAGE', 'job Applied');
    // if(isset($_REQUEST['rUpdate'])){
    //   $rPassword=$_REQUEST['rPassword'];

    //   $sql = "UPDATE users SET u_pass = '$rPassword' WHERE u_number='$rNumber'  and r_from = 'EMPLOYER'  ";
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

  // delete request  from table jobapply
   if (isset($_REQUEST['sReject'])) {
    $jId =$_REQUEST['jId'];
    $eeNumber =$_REQUEST['eNumber'];
    // $sqld = "DELETE FROM `messages` WHERE `j_id`='$jId' and `e_number`= '$eeNumber'";
    // $sqld = "DELETE FROM  `jobapply`  WHERE `e_jid`='$jId' and `s_number`='$eeNumber'";
    
      $sqld = "DELETE FROM  `messages`  WHERE `m_id`='$jId'";
    $result= mysqli_query($conn,$sqld);
    if ($result) {
      echo'<script>alert("request deleted Succcessfully..!!!")</script>';
    }
  }


  // request to leave job from msg table 

  if (isset($_REQUEST['QuitJob'])) {
    $jId =$_REQUEST['jId'];
    $eeNumber =$_REQUEST['eNumber'];
    // $sqld = "DELETE FROM `messages` WHERE `j_id`='$jId' and `e_number`= '$eeNumber'";
    $sqld = "UPDATE `messages` SET  `quit_status`='YES' WHERE `j_id`='$jId' and `s_number`='$eeNumber'";
    $sqldd = "DELETE FROM `job_profiles` WHERE `l_id`='$jId'";
    $result= mysqli_query($conn,$sqld);
    $resultt= mysqli_query($conn,$sqldd);
    if ($result and $resultt ) {
      echo'<script>alert("Job Quit Succcessfully..!!!")</script>';
    }
  }

  
  // request to leave job from jobapply table 
  if (isset($_REQUEST['QuitJobj'])) {
    $jId =$_REQUEST['jId'];
    $eeNumber =$_REQUEST['eNumber'];
    // $sqld = "DELETE FROM `messages` WHERE `j_id`='$jId' and `e_number`= '$eeNumber'";
    $sqld = "UPDATE `jobapply` SET  `quit_status`='YES' WHERE `e_jid`='$jId' and `s_number`='$eeNumber'";
    $result= mysqli_query($conn,$sqld);
    if ($result) {
      echo'<script>alert("Job Quit Succcessfully in job apply..!!!")</script>';
    }
  }


?>

<!-- echo "<script> location.href='editProfile.php'; </script>"; -->
<!DOCTYPE html>
<html lang="en">
  <head>
      
    <title>Applied Jobs | NoDegreeNoProb</title>
      <link rel="icon" type="image/x-icon" href="../images/logo.jpg">

    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    
    

<!-- Bootstrap core CSS -->
<link href="../assets/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- link for bootstrap css -->
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css" />
    <!-- style css internal -->
    <link rel="stylesheet" href="jstyle.css" /> 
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
            <a class="nav-link  " href="logout.php">
              <i class="fas fa-sign-out-alt me-1"></i>
              Logout
            </a>
          </li>
        </ul>
        </div>
      </nav>
      <div class="col-lg-10 col-md-10" style="margin-top:60px" >

        <div class="wrapper  mb-5 card container bg-light">
      <!-- <div class="title-text">
        <div class="title login">Login Form</div>
        <div class="title signup">Signup Form</div>
      </div> -->
      <div class="form-container">
        <div class="slide-controls">
          <input type="radio" name="slide" id="login" checked>
          <input type="radio" name="slide" id="signup">
          <label for="login" class="slide login">Current Jobs</label>
          <label for="signup" class="slide signup">Waiting Job Confirmation</label>
          <div class="slider-tab"></div>
        </div>
        <div class="form-inner">
            <form class="login mt-3">
            <div class="row">
              <!-- jobapply table  -->
              <?PHP
                $sStatus = "confirmed";
                $sql = "SELECT * FROM jobapply WHERE s_number='$sNumber' and status='$sStatus' and quit_status=''";
                //   $sql = "select * from messages where e_number=='%$eNumber%'";
                $result = mysqli_query($conn,$sql);
                if(mysqli_num_rows($result) > 0){              
                  while($row = mysqli_fetch_assoc($result)){?>
                    <div class="col-md-6  mb-3" style="">
                      <div class="alert alert-light">
                        <h5 class=" text-danger"> <strong><?php echo strtoupper($row['e_jtitle']) ?></strong></h5>
                          <div class="row">
                            <div class="col-lg-6 col-md-4 col-12 fw-bold">
                            Job Role : <?php echo $row['e_jrole'] ?>
                            </div>

                            <div class="col-lg-1 col-md-4 col-12 ">
                            <div class="d-flex" style="height: 40px;">
                              <div class="vr"></div>
                            </div>
                            </div>
                            <div class="col-lg-5 col-md-4 col-12 fw-bold">
                            <?php echo $row['e_stype'] ?> :
                            <?php echo $row['e_salary'] ?> ₹
                            </div>
                          </div>
                          
                          <div class="">
                          <!-- <i class="fa-solid fa-map-pin fa-sm fa-fw"></i>  -->
                          <small>Job Location :</small> 
                          <small class="fw-bold"><?php echo $row['e_jloc']?></small><br>
                          
                          <!-- <i class="fa-solid fa-map-pin fa-sm fa-fw"></i>  -->
                          <small>Job type :</small> <small class="fw-bold"><?php echo $row['e_jtype']?></small><br>
                          
                          <!-- <i class="fa-solid fa-map-pin fa-sm fa-fw"></i>  -->
                          <small>Organisation Type :</small> <small class="fw-bold"><?php echo $row['e_jobO']?></small><br>
                          
                          <!-- <i class="fa-solid fa-map-pin fa-sm fa-fw"></i>  -->
                          <small>Start Work :</small> <span class="fw-bold text-danger">
                                          <?php echo $row['j_date']?>
                                        </span><small>(YYYY-MM-DD)</small><br>
                          <small>End Work :</small> <span class="fw-bold text-danger">
                                          <?php echo $row['j_edate']?>
                                        </span><small>(YYYY-MM-DD)</small><br>
                          <small>Work Time :</small> <small class="fw-bold">
                            <?php echo $row['e_jstime']?> To <?php echo $row['e_jetime']?>
                          </small><br>
                          
                          <!-- <i class="fas fa-user fa-sm fa-fw"></i> -->
                          <small>Employer :</small> <small class="fw-bold"> <?php echo $row['e_name']?></small><br>
                          
                          <!-- <i class="fas fa-solid fa-phone-volume fa-sm fa-fw"></i> -->
                          <small>Contact Number : </small><small class="fw-bold"><?php echo $row['e_number']?></small>
                        </div><hr>
                        <!-- <a href="#" class="btn btn-primary btn-sm fw-bold" style="width: 25%; ">Apply Now</a> -->
                                      <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
                                        <symbol id="check-circle-fill" fill="currentColor" viewBox="0 0 16 16">
                                          <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                                        </symbol>
                                        <symbol id="info-fill" fill="currentColor" viewBox="0 0 16 16">
                                          <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"/>
                                        </symbol>
                                        <symbol id="exclamation-triangle-fill" fill="currentColor" viewBox="0 0 16 16">
                                          <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
                                        </symbol>
                                      </svg>
                        <div class="row">
                                          <!-- <button class="btn btn-primary btn-sm fw-bold" style="width: 100%;">
                                            <small>Quit the job</small>
                                          </button> -->
                            <!-- <?php echo $row['quit_status'];?> -->
                                <?php
                                  if ($row['quit_status']=='YES') {
                                    echo'<button class="btn btn-success btn-sm" name="" style="width: 100%;" disabled><strong>Left the Job</strong></button>';
                                  }else{
                                    
                                    if ($row['request']=='accepted' and $row['quit_status']=='' and $row['work_status']=='ACTIVE' ) {?>
                                      <div class="alert alert-success fw-bold d-flex align-items-center" role="alert" style="width: 100%;">
                                        <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Success:"><use xlink:href="#check-circle-fill"/></svg>
                                        <div>
                                          <small>In Work</small>
                                        </div> 
                                      </div> <?php }  
                                      else{?>
                                        <div class="alert alert-primary fw-bold d-flex align-items-center" role="alert" style="width: 100%;">
                                          <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Info:"><use xlink:href="#info-fill"/></svg>
                                          <div>
                                            <small>Will start soon</small>
                                          </div> 
                                        </div> 
                                        <?php
                                      } ?>
                                    
                          <div class="col-lg-12 col-md-4 col-12 ">
                                  
                                    <form action="" method="post">
                                      <input type="text" name="jId" value="<?php echo $row['e_jid']?>"  hidden>
                                      <input type="text" name="eNumber" value="<?php echo $row['s_number']?>"  hidden>
                                      <button class="btn btn-primary btn-sm fw-bold " name="QuitJobj" style="width:100%;" ><small>Quit the job</small></button>
                                    </form>
                                  <?php }
                                ?>
                            
                          </div>
                        </div>
                      </div>
                    </div>
                  <?php }
                }else {
                  // echo"Wait For Conformation";
                  // echo'<div class="alert alert-warning mt-2" role="alert">You dont have any type of Job</div>';
                }
                
              ?>

              <!-- msg table  -->
              <?PHP
                          $cStatus = "confirmed";
                        $sql = "SELECT * FROM messages WHERE s_number='$sNumber' and status='$cStatus' and quit_status='' ";
                      //   $sql = "select * from messages where e_number=='%$eNumber%'";
                        $result = mysqli_query($conn,$sql);
                        if(mysqli_num_rows($result) > 0){              
                          while($row = mysqli_fetch_assoc($result)){
                          ?>
                            <div class="col-md-6  mb-3" style="">
                            <div class="alert alert-light">
                          <h5 class=" text-danger"> <strong><?php echo strtoupper($row['m_jobtitle']) ?></strong></h5>
                          <div class="row">
                            <div class="col-lg-6 col-md-4 col-12 fw-bold">
                            Job Role : <?php echo $row['m_jobrole'] ?>
                            </div>

                            <div class="col-lg-1 col-md-4 col-12 ">
                            <div class="d-flex" style="height: 40px;">
                              <div class="vr"></div>
                            </div>
                            </div>
                            <div class="col-lg-5 col-md-4 col-12 fw-bold">
                            <?php echo $row['m_salary'] ?> :
                            <?php echo $row['payment'] ?> ₹
                            </div>
                          </div>
                          
                          <div class="">
                          <!-- <i class="fa-solid fa-map-pin fa-sm fa-fw"></i>  -->
                          <small>Job Location :</small> 
                          <small class="fw-bold"><?php echo $row['m_jloc']?></small><br>
                          
                          <!-- <i class="fa-solid fa-map-pin fa-sm fa-fw"></i>  -->
                          <small>Job type :</small> <small class="fw-bold"><?php echo $row['m_jtype']?></small><br>
                          
                          <!-- <i class="fa-solid fa-map-pin fa-sm fa-fw"></i>  -->
                          <small>Organisation Type :</small> <small class="fw-bold"><?php echo $row['m_jobo']?></small><br>
                          
                          <!-- <i class="fa-solid fa-map-pin fa-sm fa-fw"></i>  -->
                          <small>Start work :</small> <span class="fw-bold text-success">
                                          <?php echo $row['j_sdate']?>
                                        </span><small>(YYYY-MM-DD)</small><br>
                          <small>End Start :</small> <span class="fw-bold text-danger">
                                          <?php echo $row['j_sdate']?>
                                        </span><small>(YYYY-MM-DD)</small><br>
                          <small>Work Time :</small> <small class="fw-bold">
                            <?php echo $row['m_stime']?> To <?php echo $row['m_etime']?>
                          </small><br>
                          
                          <!-- <i class="fas fa-user fa-sm fa-fw"></i> -->
                          <small>Employer :</small> <small class="fw-bold"> <?php echo $row['e_name']?></small><br>
                          
                          <!-- <i class="fas fa-solid fa-phone-volume fa-sm fa-fw"></i> -->
                          <small>Contact Number : </small><small class="fw-bold"><?php echo $row['e_number']?></small>
                        </div><hr>
                        <!-- <a href="#" class="btn btn-primary btn-sm fw-bold" style="width: 25%; ">Apply Now</a> -->

                        <div class="row">
                                      <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
                                        <symbol id="check-circle-fill" fill="currentColor" viewBox="0 0 16 16">
                                          <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                                        </symbol>
                                        <symbol id="info-fill" fill="currentColor" viewBox="0 0 16 16">
                                          <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"/>
                                        </symbol>
                                        <symbol id="exclamation-triangle-fill" fill="currentColor" viewBox="0 0 16 16">
                                          <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
                                        </symbol>
                                      </svg>
                          <div class="col-lg-12 col-md-4 col-12 ">
                                          <!-- <button class="btn btn-primary btn-sm fw-bold" style="width: 100%;">
                                            <small>Quit the job</small>
                                          </button> -->
                            <!-- <?php echo $row['quit_status'];?> -->
                                <?php
                                  if ($row['quit_status']=='YES') {
                                    echo'<button class="btn btn-success btn-sm" name="" style="width: 100%;" disabled><strong>Left the Job</strong></button>';
                                  }else{
                                    if ($row['j_request']=='accepted' and $row['quit_status']=='' and $row['work_status']=='ACTIVE' ) {?>
                                      <div class="alert alert-success fw-bold d-flex align-items-center" role="alert" style="width: 100%;">
                                        <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Success:"><use xlink:href="#check-circle-fill"/></svg>
                                        <div>
                                          <small>In Work</small>
                                        </div> 
                                      </div> <?php }  
                                      else{?>
                                        <div class="alert alert-primary fw-bold d-flex align-items-center" role="alert" style="width: 100%;">
                                          <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Info:"><use xlink:href="#info-fill"/></svg>
                                          <div>
                                            <small>Will start soon</small>
                                          </div> 
                                        </div> 
                                        <?php
                                      } ?>
                                    <form action="" method="post">
                                      <input type="text" name="jId" value="<?php echo $row['j_id']?>" hidden >
                                      <input type="text" name="eNumber" value="<?php echo $row['s_number']?>"  hidden>
                                      <button class="btn btn-primary btn-sm fw-bold" name="QuitJob" style="width: 100%;" ><small>Quit the job</small></button>
                                    </form>
                                  <?php }
                                ?>
                            
                          </div>
                        </div>
                      </div>
                    </div>
                          <?php 
                          }
                        }else {
                          // echo'<div class="alert alert-danger mt-2" role="alert">No any Data</div>';
                          }
                    ?>


            </div> 
            </form>
        
            <form class="signup mt-3 ">
              
                <div class="row">
              <?PHP
                $sStatus = "pending";
                $sql = "SELECT * FROM messages WHERE s_number='$sNumber' and status='$sStatus' and r_from='SERVENT' ";
                //   $sql = "select * from messages where e_number=='%$eNumber%'";
                $result = mysqli_query($conn,$sql);
                if(mysqli_num_rows($result) > 0){              
                  while($row = mysqli_fetch_assoc($result)){?>
                        <div class="col-md-6  mb-3" style="">
                        <div class="alert alert-light">
                        <h5 class=" text-danger fw-bold"><?php echo strtoupper($row['m_jobtitle']) ?></h5>
                          <div class="row">
                            <div class="col-lg-6 col-md-4 col-12 fw-bold">
                            Job Role : <?php echo $row['m_jobrole'] ?>
                            </div>

                            <div class="col-lg-1 col-md-4 col-12 ">
                            <div class="d-flex" style="height: 40px;">
                              <div class="vr"></div>
                            </div>
                            </div>
                            <div class="col-lg-5 col-md-4 col-12 fw-bold">
                            <?php echo $row['m_salary'] ?> :
                            <?php echo $row['payment'] ?> ₹
                            </div>
                          </div>
                          
                          <div class="">
                          <!-- <i class="fa-solid fa-map-pin fa-sm fa-fw"></i>  -->
                          <small>Job Location :</small> <small class="fw-bold"><?php echo $row['m_jloc']?></small><br>
                          
                          <!-- <i class="fa-solid fa-map-pin fa-sm fa-fw"></i>  -->
                          <small>Job type :</small> <small class="fw-bold"><?php echo $row['m_jtype']?></small><br>
                          
                          <!-- <i class="fa-solid fa-map-pin fa-sm fa-fw"></i>  -->
                          <small>Organisation Type :</small> <small class="fw-bold"><?php echo $row['m_jobo']?></small><br>
                          <small> Start Work :</small> <span class="fw-bold text-success">
                                          <?php echo $row['j_sdate']?>
                                        </span><small>(YYYY-MM-DD)</small><br>
                          <small>End Work :</small> <span class="fw-bold text-danger">
                                          <?php echo $row['j_edate']?>
                                        </span><small>(YYYY-MM-DD)</small><br>
                          <!-- <i class="fa-solid fa-map-pin fa-sm fa-fw"></i>  -->
                          <small>Work Time :</small> <small class="fw-bold">
                            <?php echo $row['j_sdate']?> To <?php echo $row['j_edate']?>
                          </small><br>
                          
                          <!-- <i class="fas fa-user fa-sm fa-fw"></i> -->
                          <small>Employer :</small> <small class="fw-bold"> <?php echo $row['e_name']?></small><br>
                          
                          <!-- <i class="fas fa-solid fa-phone-volume fa-sm fa-fw"></i> -->
                          <small>Contact Number : </small><small class="fw-bold"><?php echo $row['e_number']?></small>
                        </div><hr>
                        <!-- <a href="#" class="btn btn-primary btn-sm fw-bold" style="width: 25%; ">Apply Now</a> -->

                                      <div class="row">
                                        <div class="col-lg-12 col-md-4 col-12 ">
                                          <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
                                            <symbol id="exclamation-triangle-fill" fill="currentColor" viewBox="0 0 16 16">
                                              <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
                                            </symbol>
                                          </svg>
                                                <?php
                                                $j_jid = $row['e_jid'];
                                                
                                                  if ($row['j_request']=='WAITING') {?>
                                                    <div class="alert alert-warning fw-bold d-flex align-items-center" role="alert" style="width: 100%;">
                                                      <span class="spinner-border spinner-border-sm" > </span> 
                                                      <small>..wait for <strong class="text-danger"><?php echo strtoupper($row['e_name'])?> </strong>response for this Job offer</small>
                                                    </div>
                                                    <?php
                                                  }else {?>
                                                    <div class="alert alert-danger fw-bold d-flex align-items-center" role="alert" style="width: 100%;">
                                                      <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Warning:"><use xlink:href="#exclamation-triangle-fill"/></svg>
                                                      <div>
                                                        <small><?php echo strtoupper($row['e_name']) ?> rejected this job offer</small>
                                                      </div> 
                                                    </div> 
                                                    <?php
                                                  }
                                                ?>
                                            
                                        </div>
                                        <div class="col-lg-12 col-md-4 col-12 ">
                                          <form action="" method="post">
                                            <input type="text" name="jId" value="<?php echo $row['m_id']?>"  hidden>
                                            <input type="text" name="eNumber" value="<?php echo $row['s_number']?>" hidden >
                                            <button class="btn btn-danger btn-sm fw-bold" name="sReject" style="width: 100%;" ><small>Cancle request</small></button>
                                          </form>
                                        </div>
                                      </div>
                      </div>
                    </div>
                  <?php }
                }else {
                //   echo'<div class="px-5 alert alert-danger mt-2" role="alert">Apply For Jobs</div>';
                  // echo"";
                }
                ?>

            </div>
            </form>            
            
            <!-- end signup for job seekers  -->
            
        </div>
      </div>
    </div>


        <script>
            const loginText = document.querySelector(".title-text .login");
            const loginForm = document.querySelector("form.login");
            const loginBtn = document.querySelector("label.login");
            const signupBtn = document.querySelector("label.signup");
            const signupLink = document.querySelector("form .signup-link a");
            signupBtn.onclick = (()=>{
                loginForm.style.marginLeft = "-50%";
                loginText.style.marginLeft = "-50%";
            });
            loginBtn.onclick = (()=>{
                loginForm.style.marginLeft = "0%";
                loginText.style.marginLeft = "0%";
            });
            signupLink.onclick = (()=>{
                signupBtn.click();
                return false;
            });

        </script>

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


