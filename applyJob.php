<?php
include("loginCheck.php");
include("userInfo.php");
if(isset($_REQUEST['Pjob'])){
    $lName = $_REQUEST['lName'];
    $lNumber = $_REQUEST['lNumber'];
    $lJrole = $_REQUEST['lJrole'];
    $lJtype = $_REQUEST['lJtype'];
    $lOtype = $_REQUEST['lOtype'];
    $lTsalary = $_REQUEST['lTsalary'];
    $sTime = $_REQUEST['sTime'];
    $eTime = $_REQUEST['eTime'];
    $ePay = $_REQUEST['ePay'];
    
    // echo "<br>",$;
    $sql = "INSERT INTO `job_profiles`( `l_name`, `l_number`, `l_jrolel`, `l_jtype`, `l_otype`, `l_sexp`, `l_tstart`, `l_tend`, `l_pay`,`status`) VALUES ('$lName','$lNumber', '$lJrole', '$lJtype',  '$lOtype', '$lTsalary','$sTime', '$eTime','$ePay','NO')";
      if($conn->query($sql) == TRUE){
        echo'<script>alert("Congratulations!! Your Job Profile is  Created...")</script>';
        echo "<script> location.href='jobProfiles.php'; </script>";
        exit;
      } else {
        echo'<script>alert("Unable to post job profile")</script>';
      }
    
}

// number of messages
$q = "SELECT * FROM `messages` WHERE s_number ='$sNumber' and status='pending' and j_request='WAITING'  and r_from = 'EMPLOYER'  "; 
      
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

<?php
    
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <title>add Job Profile | NoDegreeNoProb</title>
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


    <div class="card container bg-light" style="margin-top:130px" >
                <form action="" method="POST" class="mx-3 py-3">
                    <h1 class="text-center ">Add New Job Profile</h1><hr>
                        
                        <div class="row">
                        <div class="col-lg-6 col-md-4 col-12">
                            <div class="form-group mb-3">
                            <!-- <i class="fas fa-user fa-lg me-1 fa-fw"></i> <label for="name" class="font-weight-bold pl-2 mb-2">Name</label> -->
                            <input type="text" class="form-control" name="lName" value ="<?php echo $sName?>" hidden>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-4 col-12">
                            <div class="form-group mb-3">
                            <!-- <i class="fas fa-solid fa-phone-volume fa-lg me-1 fa-fw"></i> <label for="dob" class="font-weight-bold pl-2 mb-2">Mobile Number</label>(format: 1234567890) -->
                            <input type="number" class="form-control" name="lNumber" value="<?php echo $sNumber?>" hidden>
                            </div>
                        </div>
                        </div>
                            
                        <div class="row">
                        <div class="col-lg-4 col-md-4 col-12">
                            <div class="form-group mb-3">
                            <i class="fas fa-user fa-lg me-1 fa-fw"></i> <label for="name" class="font-weight-bold pl-2 mb-2">Job Role</label>
                            <select class="form-select form-select-sm" name="lJrole" aria-label=".form-select-sm example" required>
                                <option value="">--select--</option>
                                <option value="Labours">Labours </option>
                                <option value="delivery boy">delivery boy </option>
                                <option value="Gardener">Gardener</option>
                                <option value="Housekeeping"> Housekeeping</option>
                                <option value="Carpenter">Carpenter</option>
                                <option value="painter">painter</option>
                                <option value="Electrician">Electrician</option>
                                <option value="cleaner">cleaner</option>
                                <option value="Security Guard">Security Guard</option>
                                <option value="Taxi Driver">Taxi Driver</option>
                                <option value="Truck Driver">Truck Driver</option>
                                <!-- <option value="2"></option>
                                <option value="2"></option> -->
                            </select>
                            </div>
                        </div>
                
                        <div class="col-lg-4 col-md-4 col-12">
                            <div class="form-group mb-3">
                                <i class="fas fa-user fa-lg me-1 fa-fw"></i> <label for="name" class="font-weight-bold pl-2 mb-2">Job Type</label>
                                <select class="form-select form-select-sm" aria-label=".form-select-sm example" name="lJtype" required>
                                    <option value="">--select--</option>
                                    
                                    <option value="Part Time">Part Time </option>
                                    <!-- <option value="Temporary">Temporary </option> -->
                                    <option value="Full Time">Full Time </option>
                                </select>  
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-4 col-12">
                        <div class="form-group mb-3">
                                <!-- <i class="fas fa-solid fa-phone-volume fa-lg me-1 fa-fw"></i>  -->
                                <label for="dob" class="font-weight-bold pl-2 mb-2">Organisation Type</label><br>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="lOtype" id="femaleGender"
                                    value="Private" checked />
                                    <label class="form-check-label" for="Organisation Type">private</label>
                                </div>
                
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="lOtype" id="maleGender"
                                    value="All Type" />
                                    <label class="form-check-label" for="Organisation Type">Business</label>
                                </div> 
                            </div>
                        </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-lg-3 col-md-4 col-12">
                                <div class="form-group mb-3">
                                <i class="fas fa-user fa-lg me-1 fa-fw"></i> <label for="name" class="font-weight-bold pl-2 mb-2">Salary Type</label>
                                <select class="form-select form-select-sm" aria-label=".form-select-sm example" name="lTsalary">
                                    <option value="">--select--</option>
                                    <option value="Per Day">per day</option>
                                    <option value="Weekly">weekly</option>
                                    <option value="Monthly">monthly</option>
                                </select>
                                </div>
                            </div>
                            
                            <div class="col-lg-4 col-md-4 col-12">
                                <div class="form-group mb-3">
                                <label for="name" class="font-weight-bold pl-2 mb-2">Work Time</label>
                                <div class="row">
                                    <div class="col-lg-5 col-md-4 col-12">
                                    <select class="form-select form-select-sm" aria-label=".form-select-sm example" name="sTime" id="select-box" required>
                                    <style>
                                        #select-box{
                                        height:40px;
                                        overflow-y:auto;
                                            width:50px;
                                        }
                                        option{
                                        overflow-y:scroll;
                                        }
                                    </style>
                                        <option value="">Start Time</option>
                                    <option value="06:00am">06:00am</option>
                                    <option value="06:30am">06:30am</option>
                                    <option value="07:00am">07:00am</option>
                                    <option value="07:30am">07:30am</option>
                                    <option value="08:00am">08:00am</option>
                                    <option value="08:30am">08:30am</option>
                                    <option value="09:00am">09:00am</option>
                                    <option value="09:30am">09:30am</option>
                                    <option value="10:00am">10:00am</option>
                                    <option value="10:30am">10:30am</option>
                                    <option value="11:00am">11:00am</option>
                                    <option value="11:30am">11:30am</option>
                                    <option value="12:00pm">12:00pm</option>
                                    <option value="12:30pm">12:30pm</option>
                                    <option value="01:00pm">01:00pm</option>
                                    <option value="01:30pm">01:30pm</option>
                                    <option value="02:00pm">02:00pm</option>
                                    <option value="02:30pm">02:30pm</option>
                                    <option value="03:00pm">03:00pm</option>
                                    <option value="03:30pm">03:30pm</option>
                                    <option value="04:00pm">04:00pm</option>
                                    <option value="04:30pm">04:30pm</option>
                                    <option value="05:00pm">05:00pm</option>
                                    <option value="05:30pm">05:30pm</option>
                                    <option value="06:00pm">06:00pm</option>
                                    <option value="06:30pm">06:30pm</option>
                                    <option value="07:00pm">07:00pm</option>
                                    <option value="07:30pm">07:30pm</option>
                                    <option value="08:00pm">08:00pm</option>
                                    <option value="08:30pm">08:30pm</option>
                                    <option value="09:00pm">09:00pm</option>
                                    <option value="09:30pm">09:30pm</option>
                                    <option value="10:00pm">10:00pm</option>
                                    <option value="10:30pm">10:30pm</option>
                                    <option value="11:00pm">11:00pm</option>
                                    <option value="11:30pm">11:30pm</option>
                                    <option value="12:00am">11:00am</option>
                                    </select>
                                    </div>
                    
                                    <div class="col-lg-2 col-md-4 col-12 text-center">
                                        <label for="" class="">To</label>
                                    </div>
                                    <div class="col-lg-5 col-md-4 col-12">
                                    <select class="form-select form-select-sm" aria-label=".form-select-sm example" name="eTime" id="select-box" required>
                                        <option value="">End Time</option>
                                        <option value="06:00am">06:00am</option>
                                        <option value="06:30am">06:30am</option>
                                        <option value="07:00am">07:00am</option>
                                        <option value="07:30am">07:30am</option>
                                        <option value="08:00am">08:00am</option>
                                        <option value="08:30am">08:30am</option>
                                        <option value="09:00am">09:00am</option>
                                        <option value="09:30am">09:30am</option>
                                        <option value="10:00am">10:00am</option>
                                        <option value="10:30am">10:30am</option>
                                        <option value="11:00am">11:00am</option>
                                        <option value="11:30am">11:30am</option>
                                        <option value="12:00pm">12:00pm</option>
                                        <option value="12:30pm">12:30pm</option>
                                        <option value="01:00pm">01:00pm</option>
                                        <option value="01:30pm">01:30pm</option>
                                        <option value="02:00pm">02:00pm</option>
                                        <option value="02:30pm">02:30pm</option>
                                        <option value="03:00pm">03:00pm</option>
                                        <option value="03:30pm">03:30pm</option>
                                        <option value="04:00pm">04:00pm</option>
                                        <option value="04:30pm">04:30pm</option>
                                        <option value="05:00pm">05:00pm</option>
                                        <option value="05:30pm">05:30pm</option>
                                        <option value="06:00pm">06:00pm</option>
                                        <option value="06:30pm">06:30pm</option>
                                        <option value="07:00pm">07:00pm</option>
                                        <option value="07:30pm">07:30pm</option>
                                        <option value="08:00pm">08:00pm</option>
                                        <option value="08:30pm">08:30pm</option>
                                        <option value="09:00pm">09:00pm</option>
                                        <option value="09:30pm">09:30pm</option>
                                        <option value="10:00pm">10:00pm</option>
                                        <option value="10:30pm">10:30pm</option>
                                        <option value="11:00pm">11:00pm</option>
                                        <option value="11:30pm">11:30pm</option>
                                        <option value="12:00am">12:00am</option>
                                    </select>
                                    </div>
                                </div>
                                </div>
                            </div>
                            
                            <div class="col-lg-3 col-md-4 col-12">
                                <div class="form-group mb-3">
                                <i class="fa fa-inr" aria-hidden="true"></i> <label for="name" class="font-weight-bold pl-2 mb-2">in ₹</label>
                                <input type="text" class="form-control" placeholder="Enter Salary" name="ePay" required>
                                </div>
                            </div>
                        </div>
                
                        <div class="row ">
                        
                        
                        <div class="col-lg-3 col-md-4 col-12 ">
                            <button type="submit" class="btn btn-primary btn-block fw-bold btn-sm " name="Pjob">
                            Add Job Profile
                            </button>
                        </div>
                        <!-- <div class="col-lg-1 col-md-4 col-12 ">
                            <button type="button" class="btn btn-secondary btn-block fw-bold btn-sm" data-bs-dismiss="modal">Close</button>
                        </div> -->
                        </div>
            
                </form>  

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


