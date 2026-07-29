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
    
    <strong class="test"><i class="fa fa-list"></i><?php echo $export_title;?></strong> <button class="btn float-end btn-sm btn-primary d-none" data-bs-toggle="modal" data-bs-target="#addcentermodal" >Add Centers</button> 
  </div>
  <div id="data_table"></div>
  <div class="card-body">
  <table id="datatable1" class="table table-striped" style="width:100%">
        <thead>
            <tr>
                <th  scope="col">Company Name</th>
                <th  scope="col">Center Code</th>
                <th class="no-sort" scope="col">Center Name</th>
                <th class="no-sort" scope="col">Route Code</th>
                <th class="no-sort" scope="col">Route Name</th>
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


function getdata(){

  var url = "https://saas.nanodairy.com/api/centers?client_center_status=1&client_center_type=1&client_cc_id="+<?php 
  if($_SESSION["mp_nano_id"]==0)
    {
        echo 1;
    }
    else
        {
            echo $_SESSION["mp_nano_id"];
        }
        ?>;

var xhr = new XMLHttpRequest();
xhr.open("GET", url);

xhr.setRequestHeader("Authorization", "Basic QzExNDg6dWpnY2RpaDZ5cGF6eHZ0cQ==");

xhr.onreadystatechange = function () {
   if (xhr.readyState === 4) {
      console.log(xhr.status);
      var data = (xhr.responseText);
      // alert(data);
      formdatatable(data);

   }};

xhr.send();

      
}
function formdatatable(data){
// alert(data);
var datas = JSON.parse(data);
// alert(data);
var datas1 = (datas.centers);
// alert(JSON.stringify(datas1));
// document.getElementById('data_table').innerHTML = JSON.stringify(datas1);
var table = $('#datatable1').dataTable({
                "bAutoWidth" : false,
                "order": [[ 0, 'asc' ] ],
                "ordering":true,
      "paging":  true,
      "pageLength":500,
      "sDom":"Bfrtp",
       "processing": true,
                "aaData" : datas1,
                columnDefs: [{
      orderable: false,
      targets: "no-sort"
    }],
                "columns" : [ {
                    "data" : "client_cc_name"
             },
             {
                    "data" : "client_center_number"
             },{
                    "data" : "client_center_name"
                }
                ,{
                    "data" : "client_route_number"
                }
                ,{
                    "data" : "client_route_name"
                },{
                    "data" : "client_center_status"
                } ],

            });
        $('#card-pre').show();
        $('#pre_load').hide();
}
            </script>
     
    </body>
</html>
