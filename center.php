<?php 
$page_id = 3;
$export_title = "Center Details";
$export_column = "0,1,2,3,4,5";
$datatable_url = "center/center_data.php";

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
                <div class="card-header">
    
    <strong class="test"><i class="fa fa-list"></i><?php echo $export_title;?></strong> <button class="btn float-end btn-sm btn-primary" onclick="nanosync()">Sync Data</button> 
  </div>
  <div id="data_table"></div>
  <div class="card-body">
  <table id="datatable1" class="table table-striped" style="width:100%">
        <thead>
            <tr>
                <th  scope="col">S.No</th>
                <th  scope="col">Center Code</th>
                <th class="no-sort" scope="col">Center Name</th>
                <th class="no-sort" scope="col">Center TS</th>
                <th class="no-sort" scope="col">Status</th>
                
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
       include 'center/center_modal.php';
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


function nanosync(){

$('#pre_load').show();
                   
    $('#card-pre').hide();

    var centerquerytype = "get_nano_center";
    
  $.ajax({
                  url: 'nano/center-query.php',
                  type: 'POST',
                  data: {
                    centerquerytype:centerquerytype
                    },
                  success: function(data) {
// alert(data);
$('#pre_load').hide();
    $('#card-pre').show();
    $('#update').toast('show'); 
                  },
                   error: function() {
                     alert('Something is wrong');
                  }
               });

}

function getdata(){

$('#pre_load').hide();
                   
    $('#card-pre').show();

 var table = $('#datatable1').DataTable();
     table.destroy();
     
var centerquerytype = "getcenter";

$.ajax({
               url: 'nano/center-data.php',
               type: 'POST',
               data: {centerquerytype: centerquerytype},
               success: function(data) {
                $('#getresult').html(data); 
                  datatableresult('centers');
                  

               },
                error: function(error) {
                  alert(eval(error));
               }
            });



      
}

function update_ts(e,f)
{

var ts = e;
const center = f.split("_");
const center_code = center[1];


$('#pre_load').hide();
                   
    $('#card-pre').show();

 var table = $('#datatable1').DataTable();
     table.destroy();
     
var centerquerytype = "center_ts_update";

$.ajax({
               url: 'nano/center-data.php',
               type: 'POST',
               data: {centerquerytype: centerquerytype,
               ts:ts,
               center_code:center_code
           },
               success: function(data) {
                getdata();

               },
                error: function(error) {
                  alert(eval(error));
               }
            });


}

            </script>
     
    </body>
</html>
