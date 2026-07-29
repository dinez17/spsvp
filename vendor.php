<?php 
$page_id = 3;
$export_title = "Vendor Details";
$export_column = "0,1,2";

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
        <div class="container-fluid">
            <div class="text-center"  id="pre_load" >
  <div class="spinner-border" role="status">
    
  </div>
  <p>Loading... Please Wait....</p>
</div>
            <div class="card" id="card-pre" style="display: none;">
                <div class="card-header">
    
    <strong class="test"><i class="fa fa-list"></i> <?php echo $export_title;?></strong> <button class="btn float-end btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addvendormodal">Add Vendors</button> 
  </div>
  <div class="card-body">
  <table id="datatable1" class="table table-responsive" style="width:100%," >
        <thead>
            <tr>
                <th  scope="col">Vendor Code</th>
                <th scope="col">Vendor Name</th>
                <th scope="col">Outstanding Amount</th>
              
                <th scope="col" class="text-center">Action</th>
            </tr>
        </thead>
        <tbody id="getresult">
            
        </tbody>
    </table>
  </div>
</div>
        </div>
 
<br>


         <!-- Footer-->
       <?php 
       include 'vendor/vendor_modal.php';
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
            <?php include 'onpageload_script.php';?>

             getdata();
            
            }

<?php include 'datatable_script.php';?>



function getdata(){
$('#card-pre').hide();
    $('#pre_load').show();
    var table = $('#datatable1').DataTable();
     table.destroy();
$.ajax({

               url: "vendor/vendor_data.php",
               
               success: function(data) {
                     $('#getresult').html(data);     
                      datatableresult();

               },
                error: function() {
                  alert('Something is wrong');
               }
            });
}

$("#add_vendor").submit(function(form) {

    event.preventDefault();
        var vendorquerytype = "insert";
        var a_v_code = document.getElementById('a_v_code').value;
        var a_v_name = document.getElementById('a_v_name').value;
        var a_add1 = document.getElementById('a_add_1').value;
        var a_add2 = document.getElementById('a_add_2').value;
        var a_city = document.getElementById('a_city').value;
        var a_state = document.getElementById('a_state').value;
        var a_pincode = document.getElementById('a_pincode').value;
        var a_mobile = document.getElementById('a_mobile').value;
        var a_email = document.getElementById('a_email').value;
        var a_gst = document.getElementById('a_gst').value;
        var a_op_bal = document.getElementById('a_op_bal').value;
        
         $.ajax({
               url: 'vendor/vendor_query.php',
               type: 'POST',
               data: {vendorquerytype: vendorquerytype,
                a_v_code:a_v_code,
                a_v_name:a_v_name,
                a_add1:a_add1,
                a_add2:a_add2,
                a_city:a_city,
                a_state:a_state,
                a_pincode:a_pincode,
                a_mobile:a_mobile,
                a_email:a_email,
                a_gst:a_gst,
                a_op_bal:a_op_bal

                   },
               success: function(data) {
                $('#addvendormodal').modal('hide');
                document.getElementById('a_v_code').value = '';
document.getElementById('a_v_name').value = '';
document.getElementById('a_add_1').value = '';
document.getElementById('a_add_2').value = '';
document.getElementById('a_city').value = '';
document.getElementById('a_state').value = '';
document.getElementById('a_pincode').value = '';
document.getElementById('a_mobile').value = '';
document.getElementById('a_email').value = '';
document.getElementById('a_gst').value = '';
document.getElementById('a_op_bal').value = '';
                getdata();
               $('#insert').toast('show');    
               },
                error: function() {
                  alert('Something is wrong');
               }
            });
       });


$("#edit_vendor").submit(function(form) {
    event.preventDefault();
        var vendorquerytype = "update";
       var e_v_id = document.getElementById('e_v_id').value;
       var e_v_name = document.getElementById('e_v_name').value;
        var e_add1 = document.getElementById('e_add_1').value;
        var e_add2 = document.getElementById('e_add_2').value;
        var e_city = document.getElementById('e_city').value;
        var e_state = document.getElementById('e_state').value;
        var e_pincode = document.getElementById('e_pincode').value;
        var e_mobile = document.getElementById('e_mobile').value;
        var e_email = document.getElementById('e_email').value;
        var e_gst = document.getElementById('e_gst').value;
        var e_op_bal = document.getElementById('e_op_bal').value;
       
         $.ajax({
               url: 'vendor/vendor_query.php',
               type: 'POST',
               data: {vendorquerytype: vendorquerytype,
               e_v_id:e_v_id,
               e_v_name:e_v_name,
               e_add1:e_add1,
               e_add2:e_add2,
               e_city:e_city,
               e_state:e_state,
               e_pincode:e_pincode,
               e_mobile:e_mobile,
               e_email:e_email,
               e_gst:e_gst,
               e_op_bal:e_op_bal
           },
               success: function(data) {
                $('#editvendormodal').modal('hide');
                getdata();
               $('#update').toast('show');   
               },
                error: function() {
                  alert('Something is wrong');
               }
            });
       });

           

function v_edit(e)
{ 
        document.getElementById('e_v_id').value = e;
        document.getElementById('e_v_code').value = document.getElementById('t_v_code['+e+']').value; 
        document.getElementById('e_v_name').value = document.getElementById('t_v_name['+e+']').value;
        document.getElementById('e_op_bal').value = document.getElementById('t_op_bal['+e+']').value;
        document.getElementById('e_add_1').value = document.getElementById('t_add1['+e+']').value;
        document.getElementById('e_add_2').value = document.getElementById('t_add2['+e+']').value;
        document.getElementById('e_mobile').value = document.getElementById('t_mobile['+e+']').value;
        document.getElementById('e_email').value = document.getElementById('t_email['+e+']').value;
        document.getElementById('e_gst').value = document.getElementById('t_gst['+e+']').value;
        document.getElementById('e_state').value = document.getElementById('t_state['+e+']').value;
        document.getElementById('e_city').value = document.getElementById('t_city['+e+']').value;
        document.getElementById('e_pincode').value = document.getElementById('t_pincode['+e+']').value;
}

function v_code_check(e){
           var a_v_code = e;
            var vendorquerytype = "check_code";
           
            $.ajax({
                  url: 'vendor/vendor_query.php',
                  type: 'POST',
                  data: {a_v_code:a_v_code,
vendorquerytype:vendorquerytype },
                  success: function(data) {
                    if(data>0)
                    {
                        alert('vendor Already Exist');
                        document.getElementById('a_v_code').value = '';
                        $('#a_v_code').focus();
                    }
                          
                  },
                   error: function() {
                     alert('Something is wrong');
                  }
                    
               });
    
      
       }

 function v_delete(e){
           var d_v_id = e;
            var vendorquerytype = "delete";
           if(confirm('Are you sure to remove this vendor ?'))
           {
            $.ajax({
                  url: 'vendor/vendor_query.php',
                  type: 'POST',
                  data: {d_v_id:d_v_id,
vendorquerytype:vendorquerytype },
                  success: function(data) {
                     getdata();
               $('#delete').toast('show');     
                  },
                   error: function() {
                     alert('Something is wrong');
                  }
               });
    
           }
       }

function v_p_delete(e){
           var d_v_id = e;
            var vendorquerytype = "pdelete";
           if(confirm('Are you sure to remove this vendor Permanantly?'))
           {
            $.ajax({
                  url: 'vendor/vendor_query.php',
                  type: 'POST',
                  data: {d_v_id:d_v_id,
vendorquerytype:vendorquerytype },
                  success: function(data) {
                       getdata();
               $('#delete').toast('show');     
                  },
                   error: function() {
                     alert('Something is wrong');
                  }
               });
    
           }
       }

       function v_activate(e){
           var d_v_id = e;
            var vendorquerytype = "activate";
           if(confirm('Are you sure to Activate this vendor ?'))
           {
            $.ajax({
                  url: 'vendor/vendor_query.php',
                  type: 'POST',
                  data: {d_v_id:d_v_id,
vendorquerytype:vendorquerytype },
                  success: function(data) {
                       getdata();
               $('#update').toast('show');      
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
