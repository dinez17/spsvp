<?php 
$page_id = 999;
include("controller_db/controller_db.php");
include 'check_token.php';
?>
<!DOCTYPE html>
<html lang="en">
   <?php include 'header.php'; ?>
    <body>
        <?php include 'nav_bar.php'; ?>
        <!-- Page content-->
        <div class="container">
            <div class="text-center mt-5">
                
                <h1>Dear Customer, Your Account has beed Expired.</h1>
                <br>
                <h1>Please Submit your Pending Dues</h1><br>
                <h1>To Continue our Services.</h1><br>
                <h1>THANK YOU.</h1><br>

            
            </div>
        </div>
      <?php 
      include 'changepasswordmodal.php';
      ?>
         <!-- Footer-->
       <?php 
       include 'footer.php';
       ?>
        <!-- Bootstrap core JS-->
        <script src="js/bootstrap.bundle.min.js"></script>
        <script src="js/custom.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
    </body>
</html>
