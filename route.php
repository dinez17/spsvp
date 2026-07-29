<?php 
$page_id = 4;
$export_title = "Route Details";
$export_column = "0,1,2";
$datatable_url = "route/route_data.php";

include("controller_db/controller_db.php");
include 'check_token.php';
include 'select_center.php';
   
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
                <div class="card-header">
    
    <strong class="test"><i class="fa fa-list"></i><?php echo $export_title;?></strong> <button class="btn float-end btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addroutemodal" onclick="$('#r_code').focus();" >Add Route</button> 
  </div>
               
  <div class="card-body  " id="select-center">
       <div class="text-center"  id="pre_load1" >
  <div class="spinner-border" role="status">
    
  </div>
  <p>Loading... Please Wait....</p>
</div>
    
  </div>
  <div class="card-body " id="route_result">
    
  <table id="datatable1" class="table table-striped" style="width:100%">
        <thead>
            <tr>
                <th  scope="col">Route Code</th>
                <th scope="col">Route Name</th>
                <th scope="col">Center Name</th>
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
       include 'route/route_modal.php';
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

                var center = sessionStorage.getItem("center");
                if (center=="") {
         document.getElementById('c_id').value="";
          
       }
       else
       {
getdata();
        sessionStorage.removeItem("center");
       }
                  $('#pre_load').hide();
                   $('#pre_load1').hide();
                   $('#route_result').hide();
    $('#card-pre').show();
    
           
            }


<?php include 'datatable_script.php';?>


function getdata() {
    var table = $('#datatable1').DataTable();
     table.destroy();
      var g_c_id= 0;
   
    $('#route_result').hide();
    $('#pre_load1').show();

var routequerytype = "getcenter";

$.ajax({
               url: 'route/route_data.php',
               type: 'POST',
               data: {routequerytype: routequerytype,
                g_c_id: g_c_id},
               success: function(data) {
                  $('#getresult').html(data); 
                  datatableresult();
                      $('#pre_load1').hide();

                  $('.g_d').show(); 
                  $('#route_result').show();    
               },
                error: function(error) {
                  alert(eval(error));
               }
            });


}


$("#add_route").submit(function(form) {
        var routequerytype = "insert";
        var r_code = document.getElementById('r_code').value;
        var r_name = document.getElementById('r_name').value;
        var r_c_value = document.getElementById('r_c_id').value;
        var r_c_id= $('#centers').find('option[value="' +r_c_value + '"]').attr('id');

         $.ajax({
               url: 'route/route_query.php',
               type: 'POST',
               data: {routequerytype: routequerytype,
                    r_code: r_code,
                    r_name: r_name,
                r_c_id: r_c_id,
                r_c_value:r_c_value},
               success: function(data) {
                sessionStorage.setItem("reloading", "insert");

                sessionStorage.setItem("center", data);
                    document.location.reload();    
               },
                error: function() {
                  alert('Something is wrong');
               }
            });
       });

            $("#edit_route").submit(function(form) {
        event.preventDefault();
        var routequerytype = "update";
        var e_r_id = document.getElementById('e_r_id').value;
        var e_r_code = document.getElementById('e_r_code').value;
        var e_r_name = document.getElementById('e_r_name').value;
        var e_r_c_id = document.getElementById('e_r_c_id').value;
        var g_c_value= $('#centers').find('option[id="' +e_r_c_id + '"]').attr('value');
         $.ajax({
               url: 'route/route_query.php',
               type: 'POST',
               data: {routequerytype: routequerytype,
                    e_r_id:e_r_id,
                    e_r_code:e_r_code,
                    e_r_c_id:e_r_c_id,
                    e_r_name:e_r_name,
                    g_c_value:g_c_value},
               success: function(data) {
                $('#get_details').click();
               $('#update').toast('show');
               },
                error: function() {
                  alert('Something is wrong');
               }
            });
       });

           

function r_edit(e)
{
    
    document.getElementById('e_r_id').value = document.getElementById('t_r_id['+e+']').value ;
        document.getElementById('e_r_code').value= document.getElementById('t_r_code['+e+']').value;
        document.getElementById('e_r_name').value = document.getElementById('t_r_name['+e+']').value ;
        document.getElementById('e_r_c_id').value = document.getElementById('t_r_c_id['+e+']').value ;
        
}

 function r_delete(e,f){
    
           var d_r_id = e;
                   var g_c_value= $('#centers').find('option[id="' +f + '"]').attr('value');
            var routequerytype = "delete";
           if(confirm('Are you sure to remove this record ?'))
           {
            $.ajax({
                  url: 'route/route_query.php',
                  type: 'POST',
                  data: {d_r_id:d_r_id,
                    g_c_value:g_c_value,
routequerytype:routequerytype },
                  success: function(data) {
                       $('#get_details').click();
               $('#delete').toast('show');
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
