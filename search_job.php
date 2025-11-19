<?php
    include("loginCheck.php");
    include("userInfo.php");

// number of messages
$q = "SELECT * FROM `messages` WHERE s_number ='$sNumber' and status='pending' and j_request='WAITING' and r_from='EMPLOYER' and r_from = 'EMPLOYER' "; 
      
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


    if (isset($_REQUEST['ApplyNow'])) {
    //   $sql = "SELECT s_number, e_jid FROM jobapply WHERE s_number='".$_REQUEST['sNumber']."' and e_jid='".$_REQUEST['jId']."'"; 
      $sql = "SELECT * FROM messages WHERE s_number='".$_REQUEST['sNumber']."' and j_id='".$_REQUEST['jId']."' and r_from='SERVENT' ";
      $result = $conn->query($sql);
      if($result->num_rows == 1){
      echo'<script>alert("You Have already Apply this Job")</script>';
      // Phone Number Already Registered...
        
    } else {
      $ssName = $_REQUEST['sName'];
      $ssNumber = $_REQUEST['sNumber'];
      $eName = $_REQUEST['eName'];
      $eNumber = $_REQUEST['eNumber'];
      $eJtitle = $_REQUEST['eJtitle'];
      $eJrole = $_REQUEST['eJrole'];
      $eJtype = $_REQUEST['eJtype'];
      $eJobO = $_REQUEST['eJobO'];
      $eJstart = $_REQUEST['jStart'];
      $eJend = $_REQUEST['jEnd'];
      $eJstype = $_REQUEST['jStype'];
      $eJpay = $_REQUEST['jPay']; 
      $eJlo = $_REQUEST['jLocation'];
      $eJid = $_REQUEST['jId'];
      $jdate = $_REQUEST['jdate'];
      $jedate = $_REQUEST['jedate'];
      $status = "pending";

    //   $sql = "INSERT INTO `jobapply`(`s_name`, `s_number`, `e_name`, `e_number`, `e_jtitle`, `e_jrole`, `e_jtype`, `e_jobO`, `e_jstime`, `e_jetime`, `e_stype`, `e_salary`,`e_jloc`, `e_jid`, `status`,`request`,`j_date`,`j_edate`,`payment_status`) VALUES ('$ssName', '$ssNumber','$eName', '$eNumber','$eJtitle', '$eJrole','$eJtype', '$eJobO','$eJstart', '$eJend','$eJstype', '$eJpay','$eJlo','$eJid', '$status','WAITING','$jdate','$jedate','PENDING')"; 
      
      
      $sql = "INSERT INTO `messages`(`e_name`, `e_number`,`s_name`, `s_number`, `m_jtype`, `m_jobo`, `m_jobrole`, `m_salary`, `m_stime`, `m_etime`, `j_id`,`status`,`payment`,`m_jobtitle`,`m_jloc`,`j_sdate`,`j_edate`,`j_request`,`payment_status`,`r_from`,`r_to`) VALUES ('$eName', '$eNumber','$ssName', '$ssNumber','$eJtype', '$eJobO','$eJrole', '$eJstype', '$eJstart', '$eJend', '$eJid','$status','$eJpay','$eJtitle','$eJlo','$jdate','$jedate','WAITING','PENDING','SERVENT','EMPLOYER')";
      
      if($conn->query($sql) == TRUE){
        echo'<script>alert("Congratulations!! Request send successfully to Employer for this Job. please wait for Employer response")</script>';
        echo"<script> location.href='AppliedJob.php'; </script>";
      } else {
        echo'<script>alert("Unable to Apply")</script>';
      }
      
    }
  }
   
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <title>Search job</title>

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
      <a style="" href="home.php">Home</a> || <a href="search_job.php">All Jobs</a>
    </div>

    <div class=" card container " style=" background-color: rgb(255, 202, 211);" >
      <form action="" method="POST" class="mx-3">
        <h5 class=" mt-2 text-center"> Find Job<hr></h5>
        <div class="row " style="">
          <div class="col-lg-1 col-md-4 col-12">
          </div>         
          <div class="col-lg-1 col-md-4 col-12">
            <div class="form-group mb-3 fw-bold">
              <label for="name" class="font-weight-bold pl-2 mb-2">Job Role </label>
              <!-- <input type="text" class="form-control" placeholder="" name="rJobrole" required> -->
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-12">
                <select class="form-select form-select-sm" name="Jrole" aria-label=".form-select-sm example" required>
                  <option value="">---select Job Role--- </option>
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
          <div class="col-lg-3 col-md-4 col-12">
            <!-- <div class="form-group mb-3">
              <label for="name" class="font-weight-bold pl-2 mb-2 ">Job Location</label>
              <select class="form-select form-select-sm " name="Jlocation" aria-label=".form-select-sm example" required>
                <option value="">select pin code</option>
                <option value="412201">412201 (kunjirwadi)</option>
                <option value="412202">412202 (uruli kanchan)</option>
                <option value="412301">412301 (saswad)</option>
                <option value="412211">412211 (hadapsar)</option>
              </select>
            </div> -->

            <div class="form-group mb-2" style="">
              <button type="submit" class="btn btn-danger fw-bold btn-block  font-weight-bold btn-sm" name="Rfind">
                find job
              </button>
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-12">
            <div class="form-group mb-3" style="" >
                <!-- <a type="button" href="search_job.php" class="btn btn-primary text-dark fw-bold "> All jobs</a> -->
                <a type="button" class="btn btn-primary fw-bold mb-1 btn-sm" href="search_job.php" style="width:100%">All Jobs</a>      

              </div>
          </div>
        </div>
      </form>
    </div>

  <div class="  container mt-5" style="" >
    <!-- all jobs -->
  <div class="row ">
    <?php
      if(!empty($_REQUEST['Jrole']) || !empty($_REQUEST['Jlocation']))
      {
            $Jrole = $_REQUEST['Jrole'];
            // $Jlocation = $_REQUEST['Jlocation'];
            // and e_jlocation like '%$Jlocation%'
          $sql = "select * from jobs where e_jrole like '%$Jrole%' and `status`='NO' ";
          $result = mysqli_query($conn,$sql);
          if(mysqli_num_rows($result) > 0)
          {
            while($row = mysqli_fetch_assoc($result))
            {
            ?>
                <div class="col-lg-6 col-md-4 col-12 mb-4">
                  <div class="card" style=" background-color: ">
                    <div class="card-body">
                      <h4 class="card-title text-danger"><?php echo strtoupper($row['e_jtitle']) ?></h4>
                        <div class="row">
                          <div class="col-lg-5 col-md-4 col-12 fw-bold">
                            Job Role : <?php echo $row['e_jrole'] ?>
                          </div>
                          <!-- <div class="col-lg-1 col-md-4 col-12">
                          <div class="d-flex" style="height: 40px;">
                            <div class="vr"></div>
                          </div>
                          </div> -->
                                    <!--                           
                          <div class="col-lg-4 col-md-4 col-12 fw-bold">
                          Job Time : <?php echo $row['e_jtype'] ?>
                          
                          </div> -->

                          <div class="col-lg-1 col-md-4 col-12 ">
                          <div class="d-flex" style="height: 40px;">
                            <div class="vr"></div>
                          </div>
                          </div>
                          <div class="col-lg-5 col-md-4 col-12 fw-bold">
                          <?php echo $row['e_stype'] ?> :
                          <?php echo $row['e_pay'] ?> ₹
                          </div>
                        </div>
                        
                        <div class="">
                        <!-- <i class="fa-solid fa-map-pin fa-sm fa-fw"></i>  -->
                        <small>Job Location :</small> <small class="fw-bold"><?php echo $row['e_jlocation']?></small><br>
                        
                        <!-- <i class="fa-solid fa-map-pin fa-sm fa-fw"></i>  -->
                        <small>Job type :</small> <small class="fw-bold"><?php echo $row['e_jtype']?></small><br>
                        
                        <!-- <i class="fa-solid fa-map-pin fa-sm fa-fw"></i>  -->
                        <small>Organisation Type :</small> <small class="fw-bold"><?php echo $row['e_otype']?></small><br>
                        
                        <!-- <i class="fa-solid fa-map-pin fa-sm fa-fw"></i>  -->
                        <small>Start Work  :</small> <span class="fw-bold text-success">
                                         <?php echo $row['j_date']?>
                                      </span><small>(YYYY-MM-DD)</small><br>
                        <small>end Work  :</small> <span class="fw-bold text-danger">
                                         <?php echo $row['j_edate']?>
                                      </span><small>(YYYY-MM-DD)</small><br>
                        <small>Work Time :</small> <small class="fw-bold">
                          <?php echo $row['e_tstart']?> To <?php echo $row['e_tend']?>
                        </small><br>
                        
                        <!-- <i class="fas fa-user fa-sm fa-fw"></i> -->
                        <small>Employer Name :</small> <small class="fw-bold"> <?php echo $row['e_name']?></small><br>
                        
                        <!-- <i class="fas fa-solid fa-phone-volume fa-sm fa-fw"></i> -->
                        <small>Contact Number : </small><small class="fw-bold"><?php echo $row['e_number']?></small>
                      </div><hr>
                      <!-- <a href="#" class="btn btn-primary btn-sm fw-bold" style="width: 25%; ">Apply Now</a> -->
                      <form action="" method="post">
                                      <input type="text" name="sName" value="<?php echo $sName?>" hidden>
                                      <input type="text" name="sNumber" value="<?php echo $sNumber?>" hidden>
                                      <input type="text" name="eName" value="<?php echo $row['e_name']?>" hidden>
                                      <input type="text" name="eNumber" value="<?php echo $row['e_number']?>" hidden>
                                      <input type="text" name="eJtitle" value="<?php echo $row['e_jtitle']?>" hidden>
                                      <input type="text" name="eJrole" value="<?php echo $row['e_jrole']?>" hidden>
                                      <input type="text" name="eJtype" value="<?php echo $row['e_jtype']?>" hidden>
                                      <input type="text" name="eJobO" value="<?php echo $row['e_otype']?>" hidden>
                                      <input type="text" name="jStart" value="<?php echo $row['e_tstart']?>" hidden>
                                      <input type="text" name="jEnd" value="<?php echo $row['e_tend']?>" hidden>
                                      <input type="text" name="jStype" value="<?php echo $row['e_stype']?>" hidden>
                                      <input type="text" name="jPay" value="<?php echo $row['e_pay']?>" hidden>
                                      <input type="text" name="jLocation" value="<?php echo $row['e_jlocation']?>" hidden>
                                      <input type="text" name="jId" value="<?php echo $row['j_id']?>" hidden>
                                      <input type="text" name="jdate" value="<?php echo $row['j_date']?>" hidden>
                                      <input type="text" name="jedate" value="<?php echo $row['j_edate']?>" hidden>
                                      <button  class="btn btn-primary btn-sm fw-bold" style="width: 30%; "
                                      name="ApplyNow">Apply Now</button>
                                    </form>
                    </div>
                  </div>
                </div>
            <?php
            }
          }
          else {
            echo"result not found";
          }
      }else
        {
          ?>
  </div>

              <div class="row ">
                <?PHP
                  $sql = "select * from jobs where `status`='NO'";
                  $result = mysqli_query($conn,$sql);
                  if(mysqli_num_rows($result) > 0){
                      
                      
                      while($row = mysqli_fetch_assoc($result)){
                ?>
                <div class="col-lg-6 col-md-4 col-12 mb-4">
                  <div class="card" style=" background-color: ">
                    <div class="card-body">
                      <h4 class="card-title text-danger"><?php echo strtoupper($row['e_jtitle']) ?></h4>
                        <div class="row">
                          <div class="col-lg-5 col-md-4 col-12 fw-bold">
                            Job Role : <?php echo $row['e_jrole'] ?>
                          </div>
                          <!-- <div class="col-lg-1 col-md-4 col-12">
                          <div class="d-flex" style="height: 40px;">
                            <div class="vr"></div>
                          </div>
                          </div> -->
                                    <!--                           
                          <div class="col-lg-4 col-md-4 col-12 fw-bold">
                          Job Time : <?php echo $row['e_jtype'] ?>
                          
                          </div> -->

                          <div class="col-lg-1 col-md-4 col-12 ">
                          <div class="d-flex" style="height: 40px;">
                            <div class="vr"></div>
                          </div>
                          </div>
                          <div class="col-lg-5 col-md-4 col-12 fw-bold">
                          <?php echo $row['e_stype'] ?> :
                          <?php echo $row['e_pay'] ?> ₹
                          </div>
                        </div>
                        
                        <div class="">
                        <!-- <i class="fa-solid fa-map-pin fa-sm fa-fw"></i>  -->
                        <small>Job Location :</small> <small class="fw-bold"><?php echo $row['e_jlocation']?></small><br>
                        
                        <!-- <i class="fa-solid fa-map-pin fa-sm fa-fw"></i>  -->
                        <small>Job type :</small> <small class="fw-bold"><?php echo $row['e_jtype']?></small><br>
                        
                        <!-- <i class="fa-solid fa-map-pin fa-sm fa-fw"></i>  -->
                        <small>Organisation Type :</small> <small class="fw-bold"><?php echo $row['e_otype']?></small><br>
                        
                        <!-- <i class="fa-solid fa-map-pin fa-sm fa-fw"></i>  -->
                        <small>Start Work  :</small> <span class="fw-bold text-success">
                                         <?php echo $row['j_date']?>
                                      </span><small>(YYYY-MM-DD)</small><br>
                        <small>end Work  :</small> <span class="fw-bold text-danger">
                                         <?php echo $row['j_edate']?>
                                      </span><small>(YYYY-MM-DD)</small><br>
                        <small>Work Time :</small> <small class="fw-bold">
                          <?php echo $row['e_tstart']?> To <?php echo $row['e_tend']?>
                        </small><br>
                        
                        <!-- <i class="fas fa-user fa-sm fa-fw"></i> -->
                        <small>Employer Name :</small> <small class="fw-bold"> <?php echo $row['e_name']?></small><br>
                        
                        <!-- <i class="fas fa-solid fa-phone-volume fa-sm fa-fw"></i> -->
                        <small>Contact Number : </small><small class="fw-bold"><?php echo $row['e_number']?></small>
                      </div><hr>
                      <!-- <a href="#" class="btn btn-primary btn-sm fw-bold" style="width: 25%; ">Apply Now</a> -->
                      <form action="" method="post">
                                      <input type="text" name="sName" value="<?php echo $sName?>" hidden>
                                      <input type="text" name="sNumber" value="<?php echo $sNumber?>" hidden>
                                      <input type="text" name="eName" value="<?php echo $row['e_name']?>" hidden>
                                      <input type="text" name="eNumber" value="<?php echo $row['e_number']?>" hidden>
                                      <input type="text" name="eJtitle" value="<?php echo $row['e_jtitle']?>" hidden>
                                      <input type="text" name="eJrole" value="<?php echo $row['e_jrole']?>" hidden>
                                      <input type="text" name="eJtype" value="<?php echo $row['e_jtype']?>" hidden>
                                      <input type="text" name="eJobO" value="<?php echo $row['e_otype']?>" hidden>
                                      <input type="text" name="jStart" value="<?php echo $row['e_tstart']?>" hidden>
                                      <input type="text" name="jEnd" value="<?php echo $row['e_tend']?>" hidden>
                                      <input type="text" name="jStype" value="<?php echo $row['e_stype']?>" hidden>
                                      <input type="text" name="jPay" value="<?php echo $row['e_pay']?>" hidden>
                                      <input type="text" name="jLocation" value="<?php echo $row['e_jlocation']?>" hidden>
                                      <input type="text" name="jId" value="<?php echo $row['j_id']?>" hidden>
                                      <input type="text" name="jdate" value="<?php echo $row['j_date']?>" hidden>
                                      <input type="text" name="jedate" value="<?php echo $row['j_edate']?>" hidden>
                                      <button  class="btn btn-primary btn-sm fw-bold" style="width: 30%; "
                                      name="ApplyNow">Apply Now</button>
                                    </form>
                    </div>
                  </div>
                </div>
                <?php 
                }
                }else {
                    echo'empty';
                  }
                ?>
              </div>
          <?php
        }
    
		    	?>  
          </div>
  <!-- all jobs -->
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


