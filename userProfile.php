<?php
    include("loginCheck.php");
    include("userInfo.php");
    // define('TITLE', 'user Profile');
define('PAGE', 'userProfile');
    if(isset($_REQUEST['rUpdate'])){
      $rPassword=$_REQUEST['rPassword'];

      $sql = "UPDATE seekers SET s_pass = '$rPassword' WHERE s_number='$sNumber'";
    if ($conn->query($sql) == TRUE) {
      echo'<script>alert("Password Updated Successfully...")</script>';
      echo'<script> location.href="userProfile.php";</script>';
    }else{
      

    } 
  }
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






<div class="" style="margin-top:40px;">

  <div class="container-fluid  " >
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
      <div class="col-sm-10 col-md-10  ">
        <hr class="text-white"><hr class="text-white"><hr class="text-white">
      <div class="card container bg-light"  >
      <form action="" method="POST" class="mx-3">
      <div class="row">
        <?php 
 
          // Full name of the user 
          $user_full_name = $sName; 
          
          $full_name_arr = explode(" ", $user_full_name); 
          $full_name_arr_end = end($full_name_arr); 
          $firstWord = !empty($full_name_arr[0])?$full_name_arr[0]:''; 
          $lastWord = !empty($full_name_arr_end[0])?$full_name_arr_end[0]:''; 
          $charF = !empty(mb_substr($firstWord, 0, 1))?mb_substr($firstWord, 0, 1):''; 
          $charL = !empty(mb_substr($lastWord, 0, 1))?mb_substr($lastWord, 0, 1):''; 
          $shortChar = $charF.$charL; 
          
        ?>
      
          <div class="col-lg-5 col-md-4 col-12 ">
          </div>
          <div class="col-lg-2 col-md-4 col-12">
          <div class="profile-image text-center" style="margin-top:">
              <?php echo strtoupper($shortChar); ?>
            </div>
          </div>
          <div class="col-lg-5 col-md-4 col-12">
          </div>
        
            <h3 class="text-center py-2">
            Welcome <strong for="" style="color: rgb(219, 44, 58)"><?php echo strtoupper ($sName) ?> !!!</strong> 
          </h3>

      
        <div class="col-lg-4 col-md-4 col-12">
            <div class="form-group mb-3">
                      <i class="fas fa-user fa-lg me-1 fa-fw"></i> <label for="name" class="font-weight-bold pl-2 mb-2">Name</label>
                      <input type="text" class="form-control" value="<?php echo $sName?>" readonly>
                  </div>

                  <div class="form-group mb-3">
                  <i class="fas fa-solid fa-phone-volume fa-lg me-1 fa-fw"></i> <label for="dob" class="font-weight-bold pl-2 mb-2">Mobile Number</label>
                      <input type="text" class="form-control" value="<?php echo $sNumber?>" readonly>
                  </div>

                  <div class="form-group mb-3">
                  <i class=" fas fa-sharp fa-solid fa-lg fa-id-card me-1 fa-fw"></i> <label for="branch" class="font-weight-bold pl-2 mb-2" >Aadhar Number</label>
                      <input type="text" class="form-control" value="<?php echo $sAadhar?>" readonly>
                  </div>

                  <div class="form-group mb-3">
                  <i class="fas fa-envelope fa-lg me-1 fa-fw"></i><label for="email" class="font-weight-bold pl-2 mb-2">Email</label>
                      <input type="email" class="form-control" value="<?php echo $sEmail?>" readonly >
                  </div>
        </div>

        <div class="col-lg-4 col-md-4 col-12">
                <div class="form-group mb-3">
                <i class="fa-solid fa-map-pin fa-lg me-1 fa-fw"></i> <label for="address" class="font-weight-bold pl-2 mb-2">Address</label>
                      <input type="textarea" class="form-control" value="<?php echo $sAddress?>" name="rAddress" readonly >
                  </div>

                  <div class="form-group mb-3">
                    <i class="fa-solid fa-location-pin fa-lg me-1 fa-fw"></i> <label for="pin code" class="font-weight-bold pl-2 mb-2">Pin Code </label>
                      <input type="tel" class="form-control" value="<?php echo $sPin?>" readonly>
                  </div>

                  <div class="form-group mb-3">
                        <i class="fas fa-key fa-lg me-1 fa-fw"></i> <label for="pass" class="font-weight-bold pl-2 mb-2"> Password</label>
                        <input type="text" class="form-control fw-bold" value="<?php echo $sPassword?>" name="rPassword"  id="myInput" required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters">
                    
                    <input type="checkbox" onclick="myFunction()"> Show Password
                    <script>
                      function myFunction() {
                        var x = document.getElementById("myInput");
                        if (x.type === "password") {
                        x.type = "text";
                        } else {
                        x.type = "password";
                        }
                      }
                    </script>
                  </div>
                    
                  <button type="submit" class="btn btn-warning btn-block shadow-sm fw-bold btn-sm mb-2" name="rUpdate">
                    Update Password
                </button>
                </form>
                <?php if(isset($passmsg)){ echo $passmsg;} ?>

            </div>
            <div class="col-lg-1 col-md-1 pl-2">
                <div class="d-flex" style="height: 100%;">
                    <div class="vr"></div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-12 ">
                
                <?php
                    $sqllv = "SELECT `id`, `role`, `name`, `mobile`, `acc_num`, `ifsc` FROM `bank_details` WHERE `mobile`='$sNumber' LIMIT 1;";
                    $resulttv = $conn->query($sqllv);
                    if ($resulttv->num_rows == 1) {
                        $row = $resulttv->fetch_assoc(); ?>
                        <h5>Your Bank Details:</h5>
                        <form action="" method="POST">
                            <div class="form-group mb-3">
                                <i class="fas fa-user fa-lg me-1 fa-fw"></i> <label for="name" class="font-weight-bold pl-2 mb-2">Bank Account Number</label>
                                <input type="text" class="form-control form-group" value="<?php echo $row['acc_num'] ?>" name="name" style="background-color:white" readonly />
                            </div>
                            <div class="form-group mb-3">
                                <i class="fas fa-user fa-lg me-1 fa-fw"></i> <label for="name" class="font-weight-bold pl-2 mb-2">Bank IFSC Code</label>
                                <input type="text" class="form-control form-group" value="<?php echo $row['ifsc'] ?>" name="name" style="background-color:white" readonly />
                            </div>
                            <div class="form-group mb-3">
                                <i class="fas fa-user fa-lg me-1 fa-fw"></i> <label for="name" class="font-weight-bold pl-2 mb-2">Acc Holder Name</label>
                                <input type="text" class="form-control form-group" value="<?php echo $sName ?>" name="name" style="background-color:white" readonly />
                            </div>
                        </form>
                        <?php
                    }else{ 
                        if(isset($_REQUEST['submit'])){
                            $account=$_REQUEST['account'];
                            $ifsc = $_REQUEST['ifsc'];
                            $role="Job Seeker";
                            $sql = "INSERT INTO `bank_details`(`role`, `name`, `mobile`, `acc_num`, `ifsc`) VALUES ('$role','$sName','$sNumber','$account','$ifsc')";
                            if ($conn->query($sql) == TRUE) {
                              echo'<script>alert("Upload Bank Details Successfully...")</script>';
                              echo'<script> location.href="userProfile.php";</script>';
                            }else{
                              echo'<script>alert("error...")</script>';
                            } 
                         }
                        ?>
                        <h5>Enter Bank Details:</h5>
                        <form action="" method="POST">
                            <div class="form-group mb-3">
                                <i class="fas fa-user fa-lg me-1 fa-fw"></i> <label for="name" class="font-weight-bold pl-2 mb-2">Bank Account Number</label>
                                <input type="text" class="form-control" placeholder="enter Acc Number" name="account" required>
                            </div>
                            <div class="form-group mb-3">
                                <i class="fas fa-user fa-lg me-1 fa-fw"></i> <label for="name" class="font-weight-bold pl-2 mb-2">Bank IFSC Code</label>
                                <input type="text" class="form-control" placeholder="enter IFSC Code" name="ifsc" required>
                            </div>
                            <div class="form-group mb-3">
                                <i class="fas fa-user fa-lg me-1 fa-fw"></i> <label for="name" class="font-weight-bold pl-2 mb-2">Acc Holder Name</label>
                                <input type="text" class="form-control form-group" value="<?php echo $sName ?>" name="name" style="background-color:white" readonly />
                            </div>
                            <button type="submit" class="btn btn-primary btn-block shadow-sm fw-bold btn-sm mb-2" name="submit">
                                Submit
                            </button>
                        </form>    
                    <?php
                    }
                ?>
                
            </div>
        </div>

      </div>

                    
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


