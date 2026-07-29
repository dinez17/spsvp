<?php 
$page_id = 2;
include("controller_db/controller_db.php");
include 'check_token.php';

$result_company = "select * from company_profile WHERE comp_code = ".$_SESSION["mp_usercomp"];
                            $company_result = $mysqli->query($result_company); 
                            $row_company = mysqli_fetch_assoc($company_result);
                $total_company_rows = mysqli_num_rows($company_result);
?>
<!DOCTYPE html>
<html lang="en">
   <?php include 'header.php'; ?>
    <body>
        <?php include 'nav_bar.php'; ?>
        <!-- Page content-->
        <div class="container">
            <div class="card" style="height: 40rem;">
  <div class="card-body">
    <h5 class="card-title text-center bg-light">COMPANY PROFILE</h5>
    <br>
    <form class="row g-3 needs-validation" novalidate action="comp_profile_update.php" method="post">
  <div class="col-md-4">
    <label for="companyname" class="form-label">Company name</label>
    <input type="text" class="form-control" name="companyname" id="companyname" value="<?php echo $row_company['comp_name']; ?>" required readonly>
    
  </div>
  <div class="col-md-4">
    <label for="address1" class="form-label">Address1</label>
    <input type="text" class="form-control" id="address1" name="address1" value="<?php echo $row_company['comp_address1']; ?>" required>
    
  </div>
  <div class="col-md-4">
    <label for="address2" class="form-label">Address2</label>
    <div class="input-group has-validation">
      <input type="text" class="form-control" name="address2" id="address2" value="<?php echo $row_company['comp_address2']; ?>" aria-describedby="inputGroupPrepend" required>
     
    </div>
  </div>
  <div class="col-md-2">
    <label for="city" class="form-label">City</label>
    <input type="text" class="form-control" id="city" name="city" value="<?php echo $row_company['comp_city']; ?>" required>
    
  </div>
  <div class="col-md-2">
    <label for="pincode" class="form-label">Pincode</label>
    <input type="text" class="form-control" name="pincode" id="pincode" value="<?php echo $row_company['comp_pincode']; ?>" required>
    
  </div>
  <div class="col-md-3">
    <label for="mobile" class="form-label">Mobile</label>
    <div class="input-group has-validation">
      <input type="text" class="form-control" name="mobile" id="mobile" value="<?php echo $row_company['comp_mobile']; ?>" aria-describedby="inputGroupPrepend" required>
      
    </div>
  </div>
  <div class="col-md-5">
    <label for="email" class="form-label">Email</label>
    <input type="text" class="form-control" name="email" id="email" value="<?php echo $row_company['comp_email']; ?>" required>
    
  </div>
  <div class="col-md-6">
    <label for="gst" class="form-label">GST Number</label>
    <input type="text" class="form-control" name="gst" id="gst" value="<?php echo $row_company['comp_gst']; ?>" required>
    
  </div>
  <div class="col-md-6">
    <label for="fssai" class="form-label">FSSAI Number</label>
    <input type="text" class="form-control" name="fssai" id="fssai" value="<?php echo $row_company['comp_fssai']; ?>" required>
    
  </div>
  <div class="col-12 text-center">
    <input type="hidden" class="form-control" name="comp_detail_update" id="comp_detail_update" value="update" required>
    <button class="btn btn-primary col-md-6" type="submit">Submit</button>
  </div>
  <br>&nbsp;
  <br>
</form>
  </div>
</div>
        </div>
      
         <!-- Footer-->
       <?php 
       include 'footer.php';
       ?>
       <script type="text/javascript">
            // Example starter JavaScript for disabling form submissions if there are invalid fields
(function () {

  'use strict'

  // Fetch all the forms we want to apply custom Bootstrap validation styles to
  var forms = document.querySelectorAll('.needs-validation')

  // Loop over them and prevent submission
  Array.prototype.slice.call(forms)
    .forEach(function (form) {
      form.addEventListener('submit', function (event) {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }

        form.classList.add('was-validated')
      }, false)
    })
})()
        </script>
        <!-- Bootstrap core JS-->
        <script src="js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
        <script src="js/custom.js"></script>
        
    </body>
</html>
