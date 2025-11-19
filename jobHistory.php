<?php
    include("loginCheck.php");
    include("userInfo.php");
    // define('TITLE', 'user Profile');
define('PAGE', 'history');
    // if(isset($_REQUEST['rUpdate'])){
    //   $rPassword=$_REQUEST['rPassword'];

    //   $sql = "UPDATE users SET u_pass = '$rPassword' WHERE u_number='$rNumber'";
    // if ($conn->query($sql) == TRUE) {
    //   echo'<script>alert("Password Updated Successfully...")</script>';
    // }else{
      

    // } 
  //}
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
    <link rel="stylesheet" href="table.css" /> 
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


    <div class="container-fluid mb-5 " style="margin-top:40px;">
        <div class="row">
            <nav class=" col-sm-2 bg-light sidebar py-5 d-print-none">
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
                    Notifications  <sup class="fw-bold" ><?php echo $Nrow?></sup>
                    
                </a>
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
            <div class="col-lg-10 col-sm-10 col-md-8  ">
            <hr class="text-white"><hr class="text-white"><hr class="text-white">
            <div class="text-center h4 fw-bold"> Job History</div> <hr>
            <div class="mt-2">
              
            <div class="outer-wrapper">
              <div class="table-wrapper">
                <table class="table table-bordered table-light ">
                    <thead class=" table-success text-center">
                        <tr class="h6" >
                            <th scope="col" class="fw-bold">Employer Name</th>
                            <th scope="col" class="fw-bold">Employer Number</th>
                            <th scope="col" class="fw-bold">Job Title</th>
                            <th scope="col" class="fw-bold">Job Role</th>
                            <th scope="col" class="fw-bold">Job Type</th>
                            <th scope="col" class="fw-bold">Job Location</th>
                            <th scope="col" class="fw-bold">start date</th>
                            <th scope="col" class="fw-bold">end date</th>
                            <th scope="col" class="fw-bold">in time</th>
                            <th scope="col" class="fw-bold">out time</th>
                            <th scope="col" class="fw-bold">salary</th>
                            <th scope="col" class="fw-bold">Work</th>
                            <th scope="col" class="fw-bold">Payment</th>
                            <th scope="col" class="fw-bold">Transaction id</th>
                        </tr>
                    </thead>
                    <?php
                      $sql = "select * from messages where s_number='$sNumber'";
                      $result = mysqli_query($conn,$sql);
                      if(mysqli_num_rows($result) > 0){?>
                      
                        <?php
                        $i=1;
                      while($row = mysqli_fetch_assoc($result)){
                        $i++;
                        ?>
                      
                        <tbody>
                          <tr>
                            <td><?php echo $row['e_name'] ?></td>
                            <td><?php echo $row['e_number'] ?></td>
                            <td><?php echo $row['m_jobtitle'] ?></td>
                            <td><?php echo $row['m_jobrole'] ?></td>
                            <td><?php echo $row['m_jtype'] ?></td>
                            <td><?php echo $row['m_jloc'] ?></td>
                            <td><?php echo $row['j_sdate'] ?></td>
                            <td><?php echo $row['j_edate'] ?></td>
                            <td><?php echo $row['m_stime'] ?></td>
                            <td><?php echo $row['m_etime'] ?></td>
                            <td class="fw-bold text-center"><?php echo $row['m_salary'] .' '. $row['payment']; ?> ₹</td>
                            <td class="text-center">
                              <?php if ($row['work_status']=="COMPLETED") {
                                echo'<strong class="text-success"> Complete</strong>';
                              }elseif ($row['work_status']=="NOT COMPLETED") {
                                echo'<strong class="text-danger">Incomplete</strong>';
                              }elseif ($row['work_status']=="ACTIVE") {
                                echo'<strong class="text-success ">Active</strong>';
                              }else{
                                echo'<strong class="text-primary "> Pending</strong>';
                                } ?>
                                
                            </td>
                            <td class="text-center">
                             <?php if ($row['payment_to_servent']=="SUCCESS") {
                                ?>
                                <div class="   text-success fw-bold d-flex align-items-center" role="alert" style="width: 100%;">
                                      <svg class="bi flex-shrink-0 me-1" width="20" height="20" role="img" aria-label="Success:"><use xlink:href="#check-circle-fill"/></svg>
                                      <div >
                                        <strong >Recived</strong>
                                      </div> 
                                    </div>
                              <?php
                              }elseif ($row['payment_to_servent']=="PENDING") {
                                ?>
                                    <div class="   text-warning fw-bold d-flex align-items-center" role="alert" style="width: 100%;">
                                      <svg class="bi flex-shrink-0 me-1" width="20" height="20" role="img" aria-label="Info:"><use xlink:href="#info-fill"/></svg>
                                      <div >
                                        <strong>Pending</strong>
                                      </div> 
                                    </div> 
                              <?php
                              }elseif ($row['payment_to_servent']=="IN PROCESSING") {
                                ?>
                                <div class="   text-primary fw-bold d-flex align-items-center" role="alert" style="width: 100%;">
                                <svg class="bi flex-shrink-0 me-1" width="20" height="20" role="img" aria-label="Info:"><use xlink:href="#info-fill"/></svg>
                                      <div >
                                        <strong >In Processing</strong>
                                      </div> 
                                    </div>
                              <?php
                              }elseif ($row['payment_to_servent']=="CANCEL") {
                                ?>
                                    <div class=" text-danger fw-bold d-flex align-items-center" role="alert" style="width: 100%;">
                                    <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Warning:"><use xlink:href="#exclamation-triangle-fill"/></svg>
                                                      <div>
                                        <strong >Cancel</strong>
                                      </div> 
                                    </div> 
                              <?php
                              }else{
                                echo'<strong class="text-secondary fw-bold ">--</strong>';
                                } ?>
                                
                            </td>
                            <td>
                                <?php 
                                // echo $row['trn_id'] 
                                if($row['payment_to_servent']=="CANCEL"){
                                    echo'
                                        <div class=" text-danger fw-bold d-flex align-items-center" role="alert" style="width: 100%;">
                                    <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Warning:"><use xlink:href="#exclamation-triangle-fill"/></svg>
                                                      <div>
                                        <strong >Cancel</strong>
                                      </div> 
                                    </div> 
                                    ';
                                }
                                if ($row['payment_to_servent']=="SUCCESS") {
                                    echo '<strong>'. $row['trn_id'] .'</strong>';
                                }
                                ?>
                            </td>
                          </tr>
                          
                        </tbody>
                      
                      <?php } 
                    }else{
                      // echo'<div class="alert alert-warning mt-2 fw-bold" role="alert">No Job Record</div>'; 
                    } ?>
                    </table>
              </div>
            </div>

            </div>
        </div>
      </div>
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


