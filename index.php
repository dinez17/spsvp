<?php 
include("controller_db/controller_db.php");

if (!isset($_SESSION)) {
session_start();

if(isset($_SESSION["mp_loggedin"]) && $_SESSION["mp_loggedin"] === true){
    header("location: dashboard.php");
    exit;
}
}

?>
<!DOCTYPE html>
<html lang="en">
   <?php include 'header.php'; ?>
    <body>
        <!-- Responsive navbar-->
        <section class="vh-100 bg-info">
  <div class="container py-5 h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-12 col-md-8 col-lg-6 col-xl-5">
        <div class="card shadow-2-strong" style="border-radius: 1rem;">
          <div class="card-body p-5 text-center">
<form name="f1" action="login_check.php" method="post">
            <h3 class="mb-5">Sign in</h3>

           <div class="form-floating mb-3">
  <input type="text" name="uname" class="form-control uname" id="floatingInput" placeholder="Username" autofocus autocomplete="off" required>
  <label for="floatingInput">Username</label>
</div>
<div class="form-floating">
  <input type="password" name="upass" class="form-control upass" id="floatingPassword" placeholder="Password" required>
  <label for="floatingPassword">Password</label>
</div>

            <!-- Checkbox -->
            <div class="form-check d-flex justify-content-start mb-4">
        
            </div>
<?php
              if(isset($_GET['id']) && $_GET['id']==1)
              {
                echo "<div style='color:red;'>Invalid Username/Password!</div>";
              }
              
              ?>
            <button class="btn btn-primary btn-lg btn-block ulogin" type="submit">Login</button>

</form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
         <!-- Footer-->
        <footer class="fixed-bottom py-2 bg-white">
            <div class="container px-4 px-lg-5"><p class="m-0 text-center text-dark">Copyright &copy; <?php echo $copyrights.'-'.$developed_by;?>. All Rights Reserved</p></div>
        </footer>
        <!-- Bootstrap core JS-->
        <script src="js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
        <script src="js/jquery.min.js"></script>
       
      
    </body>
</html>
