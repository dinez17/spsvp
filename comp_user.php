<?php 
$page_id = 22;
$export_title = "Company User Details";
$export_column = "0,1,2";
$datatable_url = "user_details/user_data.php";

include("controller_db/controller_db.php");
include 'check_token.php';

?>
<!DOCTYPE html>
<html lang="en">
   <?php include 'header.php'; ?>
    <body>
        <?php include 'nav_bar.php'; ?>


        <!-- Page content-->
        <br>
        <div class="container">
            <div class="text-center"  id="pre_load" >
  <div class="spinner-border" role="status">
    
  </div>
  <p>Loading... Please Wait....</p>
</div>
            <div class="card" id="card-pre" style="display: none;">
                <div class="card-header text-center">
    
    <strong class="test"><i class="fa fa-list"></i><?php echo $export_title;?></strong> <button class="btn float-end btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#usermodal" >Add User</button> 
  </div>
  <div class="card-body">
  <table id="datatable1" class="table table-striped text-center table-sm" style="width:100%">
        <thead>
            <tr>
                <th  scope="col">Username</th>
                <th scope="col">First Name</th>
                <th scope="col">Role</th>
                <th scope="col" class="text-center">Action</th>
            </tr>
        </thead>
        <tbody id="getresult">
            
        </tbody>
    </table>
  </div>
</div>
        </div>
 <datalist id="centers" ></datalist>
<br>


         <!-- Footer-->
       <?php 
       include 'user_details/user_modal.php';
       include 'footer.php';
       ?>

         <script src="js/jquery.min.js"></script>

        <!-- Bootstrap core JS-->
        <script src="js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
        <script src="js/custom.js"></script>
        <!-- <script src="js/jquery-3.5.1.js"></script> -->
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
                user_details();
            
            }
function check_user_exist(e)
{
    var user = e;
    var userquerytype = "compuserexist";
        $.ajax({
               url: 'user_details/user_data.php',
               type: 'POST',
               data: {userquerytype: userquerytype,
                user:user},
               success: function(data) {
                if(data>0)
                {
                  alert('user Already Exist');
                  document.getElementById('user_name').value="";
                  document.getElementById('user_name').focus();
              }
               },
                error: function(error) {
                  alert(eval(error));
               }
            });
}
<?php include 'datatable_script.php';?>

function user_details()
{

     var userquerytype = "getcompuser";
        $.ajax({
               url: 'user_details/user_data.php',
               type: 'POST',
               data: {userquerytype: userquerytype},
               success: function(data) {
                // alert(data);
                  $('#getresult').html(data); 
                  datatableresult();

$('#pre_load').hide();
            $('#card-pre').show();
               },
                error: function(error) {
                  alert(eval(error));
               }
            });

}

$("#user_form").submit(function(form) {
    event.preventDefault();
    var table = $('#datatable1').DataTable();
     table.destroy();
     $('#card-pre').hide();
     $('#pre_load').show();
    var userquerytype='insert_comp_user';
    var a_user_fname = document.getElementById('user_fname').value;
    var a_user_uname = document.getElementById('user_name').value;
    var a_user_pass = document.getElementById('user_pass').value;
    var a_user_role = document.getElementById('user_role').value;

        $.ajax({
               url: 'user_details/user_data.php',
               type: 'POST',
               data: {
                userquerytype:userquerytype,
                a_user_fname:a_user_fname,
                a_user_uname:a_user_uname,
                a_user_pass:a_user_pass,
                a_user_role:a_user_role,
                },
               success: function(data) {
                $('#card-pre').show();
                $('#pre_load').hide();
                document.location.reload();  
               },
                error: function() {
                  alert('Something is wrong');
               }
            });
});


function u_pass_change(e)
{
var uname = $('#uname-'+e).text();
//var userquerytype = "comp_change_pass";
    $('#editModeltitle').text(uname);
   document.getElementById('change_pass_id').value = e;

    
}


$('#form_change_pass').submit(function(form){
     event.preventDefault();
     $('#editusermodal').modal('hide');
     var userquerytype='comp_change_pass';
     var user_id = document.getElementById('change_pass_id').value;
     var upassword= document.getElementById('change_pass').value;
     $.ajax({
        url: 'user_details/user_data.php',
               type: 'POST',
               data: {
                userquerytype:userquerytype,
                user_id:user_id,
                upassword:upassword
               }, success: function(data) {
                $('#card-pre').show();
                $('#pre_load').hide();
                document.getElementById('change_pass').value = "";
                $('#update').toast('show');

               },
                error: function() {
                  alert('Something is wrong');
               }


     });  

});
function u_delete(e)
{
    var user_id = e;
    var userquerytype ='comp_delete_user';
    if(confirm('Are you sure to remove this record ?'))
    {
          $.ajax({
        url: 'user_details/user_data.php',
               type: 'POST',
               data: {
                userquerytype:userquerytype,
                user_id:user_id,
                }, success: function(data) {
                $('#delete').toast('show');
                  user_details();
               },
                error: function() {
                  alert('Something is wrong');
               }


     }); 
    }
}
            </script>
     
    </body>
</html>
