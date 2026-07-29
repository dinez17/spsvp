<?php 
$page_id = 999;
$export_title = "User Profile";
include("controller_db/controller_db.php");
include 'check_token.php';

$user_verify1 = "SELECT * FROM company_user_details WHERE user_id = ".$_SESSION["mp_userid"];
      $user_verify1_result = $mysqli->query( $user_verify1); 
      $row_user_verify1 = mysqli_fetch_assoc($user_verify1_result);
      $total_user_verify1_rows = mysqli_num_rows($user_verify1_result);

?>
<!DOCTYPE html>
<html lang="en">
   <?php include 'header.php'; ?>
    <body>
        <?php include 'nav_bar.php';
         ?>

            
        <!-- Page content-->
        <br>
        
    <div class="container rounded bg-white ">
    <div class="row">
        <div class="col-md-3 border-right">
            <div class="d-flex flex-column align-items-center text-center p-3 py-5"><img class="rounded-circle mt-5" width="150px" src="https://st3.depositphotos.com/15648834/17930/v/600/depositphotos_179308454-stock-illustration-unknown-person-silhouette-glasses-profile.jpg"><span class="font-weight-bold" id="fname"><?php echo strtoupper($row_user_verify1['user_fname']); ?></span><span class="text-black-50"><?php echo $_SESSION["mp_userrole"];?></span><span> </span></div>
        </div>
        <div class="col-md-8 border-right">
            <div class="p-3 py-5">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="text-right">Profile Settings</h4>
                </div>

                <div class="row mt-2">
                    <div class="col-md-6"><label class="labels">Name</label>
<input name="user_fname" id="user_fname" type="text" class="form-control" placeholder="first name" value="<?php echo strtoupper($row_user_verify1['user_fname']); ?>" onchange="profile_update(this.value,this.id)"></div>
                    <div class="col-md-6"><label class="labels">Username</label>
<input name="uname" id="uname" type="text" class="form-control" value="<?php echo strtoupper($_SESSION["mp_username"]); ?>" readonly onchange="profile_update(this.value,this.id)"></div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-12"><label class="labels">Mobile Number</label>
<input name="user_mobile" id="user_mobile" type="text" class="form-control" placeholder="enter phone number" value="<?php echo $row_user_verify1['user_mobile']; ?>" onchange="profile_update(this.value,this.id)"></div>
                    <div class="col-md-12"><label class="labels">Address Line 1</label>
<input name="user_address1" id="user_address1" type="text" class="form-control" placeholder="enter address line 1" value="<?php echo strtoupper($row_user_verify1['user_address1']); ?>" onchange="profile_update(this.value,this.id)"></div>
                    <div class="col-md-12"><label class="labels">Address Line 2</label>
<input name="user_address2" id="user_address2" type="text" class="form-control" placeholder="enter address line 2" value="<?php echo strtoupper($row_user_verify1['user_address2']); ?>" onchange="profile_update(this.value,this.id)"></div>
                    <div class="col-md-12"><label class="labels">Email ID</label>
<input name="user_email" id="user_email" type="text" class="form-control" placeholder="enter email id" value="<?php echo $row_user_verify1['user_email']; ?>" onchange="profile_update(this.value,this.id)"></div>
                  
                </div>
              
           <div class="form-check  mt-2">
  <input class="form-check-input" type="checkbox" name="flexRadioDefault" id="flexRadioDefault1">
  <label class="form-check-label" for="flexRadioDefault1">
    Change Password
  </label>
</div>
<!--     <form name="form_changepass" id="form_changepass" enctype="multipart/form-data" autocomplete="off"> -->
<div class="row mt-2 "style="display: none;" id="ch_pass">
        
    <div class="col-md-4">
        <div class="input-group mb-3">
 
  <input type="password"  name="oldpass" id="oldpass" class="form-control" placeholder="Old Password"   aria-describedby="basic-addon1" required onchange="if(this.value!==''){get_oldpass(this.value);}else{this.focus();}" onfocusout="if(this.value==''){this.focus()}">
</div>
        
    </div>
        <div class="col-md-4">
        <div class="input-group mb-3">
  
  <input type="password"  name="newpass" id="newpass" class="form-control" placeholder="New Password"  aria-describedby="basic-addon1" required>
</div>
        
    </div>
        <div class="col-md-4">
        <div class="input-group mb-3">
  
  <input type="password"  name="newpass1" id="newpass1" class="form-control" placeholder="Confirm Password"   aria-describedby="basic-addon1" required onchange="checknewpass(this.value)">
</div>
        
    </div>
   

</div>
  <!--   </form> -->

        </div>
        <!-- <div class="col-md-4">
            <div class="p-3 py-5">
                <div class="d-flex justify-content-between align-items-center experience"><span>Edit Experience</span><span class="border px-3 p-1 add-experience"><i class="fa fa-plus"></i>&nbsp;Experience</span></div><br>
                <div class="col-md-12"><label class="labels">Experience in Designing</label><input type="text" class="form-control" placeholder="experience" value=""></div> <br>
                <div class="col-md-12"><label class="labels">Additional Details</label><input type="text" class="form-control" placeholder="additional details" value=""></div>
            </div>
        </div> -->
    </div>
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
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
        <script src="js/custom.js"></script>
        <script src="js/jquery-3.5.1.js"></script>
        <script src="js/jquery.dataTables.min.js"></script>
        <script src="js/dataTables.bootstrap5.min.js"></script>

<script src="js/dataTables.buttons.min.js"></script>
<script src="js/jszip.min.js"></script>
<script src="js/pdfmake.min.js"></script>
<script src="js/vfs_fonts.js"></script>
<script src="js/buttons.html5.min.js"></script>
<script src="js/buttons.print.min.js"></script>

        <script type="text/javascript">

            window.onload = function() {
                $('#card-pre').show();
            }


            function profile_update(e,f) {
            var userquerytype = "profile_update";
    var value = e;
    var id = f;
    $.ajax({
               url: 'user_details/user_data.php',
               type: 'POST',
               data: {
                userquerytype:userquerytype,
                value:value,
                id:id,
                },
               success: function(data) {
                if(id=="user_fname")
                {
                    $('#fname').text(value);
                }
               $('#update').toast('show');
               },
                error: function() {
                  alert('Something is wrong');
               }
            });
}

 $(document).on('change','#flexRadioDefault1',function() {
         a = $("input[type='checkbox']").val();
    if(this.checked){
        $('#ch_pass').show();
        $('#oldpass').val('');
        $('#newpass').val('');
        $('#newpass1').val('');
        $('#oldpass').focus();
       
    }else{
         $('#ch_pass').hide();
    }

});

 function get_oldpass(e){
    if(e=="<?php echo $_SESSION["mp_password"];?>")
    {
         $('#newpass').focus();
    }
    else
    {
        alert('Wrong Old Password ')
        $('#oldpass').val('');
        $('#oldpass').focus(); 
    }
 }

 function checknewpass(e){

    userquerytype ='change_user_pass';
   var pass1 = e;
   var pass2 = document.getElementById('newpass').value;
   if (pass1 == pass2) {
      $.ajax({
               url: 'user_details/user_data.php',
               type: 'POST',
               data: {
                userquerytype:userquerytype,
                pass1:pass1
                },
               success: function(data) {
             document.location.reload();
               },
                error: function() {
                  alert('Something is wrong');
               }
            });

   }else{
    alert('Confirm Password Not Match');
     $('#newpass1').val('');
    $('#newpass1').focus();

   }

 }

        </script>
    </body>
</html>
