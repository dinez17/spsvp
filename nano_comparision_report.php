<?php 
$page_id = 10;
include("controller_db/controller_db.php");
include 'check_token.php';
$export_title = "Reception Report";
$export_column = "0,1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16";
$datatable_url = "reception/reception_data.php";
$d1 = date('Y-m-d',strtotime('today'));
$d2 = date('Y-m-d',strtotime('today'));

$select_weekgrp = "SELECT * FROM week_group_details WHERE w_status = 'ACTIVE' ORDER BY week_id DESC";
$select_weekgrp_result = $mysqli->query($select_weekgrp); 
 $row_select_weekgrp = mysqli_fetch_assoc($select_weekgrp_result);
$total_select_weekgrp_rows = mysqli_num_rows($select_weekgrp_result);

$select_centers = "SELECT * FROM center_details WHERE center_status = 'ACTIVE'";
$select_centers_result = $mysqli->query($select_centers); 
 $row_select_centers = mysqli_fetch_assoc($select_centers_result);
$total_select_centers_rows = mysqli_num_rows($select_centers_result);
?>
<!DOCTYPE html>
<html lang="en">
   <?php include 'header.php'; ?>
   <style type="text/css">
     @media print {
  body * {
    visibility: hidden;
  }
  .print-area, .print-area * {
    visibility: visible;
  }
  .print-area {
    position: absolute;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
  }
  
}

   </style>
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
                    <strong class="test"><i class="fa fa-list"></i><?php echo $export_title;?></strong>
                    
                    <hr>
<div class="row g_d">
               
               <div class="col-md-4">
                   <div class="input-group input-group-sm mb-3">
                       <div class="input-group-prepend">
                           <span class="input-group-text" id="inputGroup-sizing-sm">Week Group</span>
                       </div>
                       <input list="weekgrp" class="form-control form-control-sm g_d" name="w_id" id="w_id" required onfocus='this.value=""'>
                   </div>
               </div>
               <div class="col-md-4">
                     <div class="input-group input-group-sm mb-3">
                        <div class="input-group-prepend">
                           <span class="input-group-text" id="inputGroup-sizing-sm">Center</span>
                        </div>
                        <input list="centers" class="form-control form-control-sm g_d" name="c_id" id="c_id" required onfocus='this.value=""'>
                     </div>
                  </div> 
                      
                  <div class="col-md-2  ">
                     <div class="d-grid gap-2">
                        <button class="btn p-1 float-end btn-sm btn-primary g_d" id="get_details" name="get_details" >GET DETAILS</button> 
                     </div>
                  </div>
           </div>
               
               <datalist id="centers">
                <?php 
                
if($total_select_centers_rows>0)
{
  do
  {
      echo '<option id="'.$row_select_centers['center_code'].'" value="'.$row_select_centers['center_code'].'-'.$row_select_centers['center_name'].'"></option>';
  }while ($row_select_centers = mysqli_fetch_assoc($select_centers_result));
}
                ?>
               </datalist>
               <datalist id="weekgrp">

                   <?php 
                
if($total_select_weekgrp_rows>0)
{
  do
  {
      echo '<option id="'.$row_select_weekgrp['week_id'].'" value="'.$row_select_weekgrp['w_menu'].'"></option>';
  }while ($row_select_weekgrp = mysqli_fetch_assoc($select_weekgrp_result));
}
                ?>
               </datalist> 
   
<datalist id="agent_option">
  
</datalist> 
    
   
  </div>
  <div class="card-body  " id="select-center">
   <div class="text-center bg-faded" id="pre_load1"><progress id="p"  style="width:50%; color: #0dcaf0;" max=100><span>0</span>%</progress>
      <p>Loading... Please Wait....</p></div>
    
  </div>
  <div class="card-body " id="data_result">
  <table id="datatable1" class="table table-striped print-area" style="width:100%">
        <thead>
          <tr>
            <th colspan="17" style="text-align: center;"><?php echo $_SESSION['mp_comp_name'].'- ('.$_SESSION["mp_comp_sname"].')'; ?></th>
          </tr>
          <tr>
            <th colspan="17" style="text-align: left;"><div id="col_center_name">Collection Center Name :</div></th>
          </tr>
          <tr>
            <th colspan="17" style="text-align: left;"> <div id="col_center_code">Center Code :</div></th>
          </tr>
          <tr>
            <th colspan="17" style="text-align: left;"> <div id="col_period">Collection Period :</div></th>
          </tr>
          <tr>
            <th></th>
            <th></th>
            <th colspan="4" style="text-align: center;" width="20%">VLCC DATA</th>
            <th width="5%"> </th>
            <th colspan="4" style="text-align: center;" width="20%">CC DATA</th>
            <th width="5%"> </th>
            <th colspan="3" style="text-align: center;" width="20%">GERBER DATA</th>
            <th width="5%"> </th>
            <th colspan="5" style="text-align: center;" width="20%">Difference</th>
            <th width="5%"> </th>
            <th colspan="5" style="text-align: center;" width="20%">G. Difference</th>

          </tr>
            <tr>
            <th width="10%" style="white-space: nowrap;">Date</th>
            <th width="5%" style="white-space: nowrap;">Sess</th>
            <th style="white-space: nowrap;">Lrs</th>
            <th style="white-space: nowrap;">Fat</th>
            <th style="white-space: nowrap;">SNF</th>
            <th style="white-space: nowrap;">TS</th>
            <th style="white-space: nowrap;"> </th>
            <th style="white-space: nowrap;">Lrs</th>
            <th style="white-space: nowrap;">Fat</th>
            <th style="white-space: nowrap;">Snf</th>
            <th style="white-space: nowrap;">TS</th>
            <th style="white-space: nowrap;"> </th>
            <th style="white-space: nowrap;">Fat</th>
            <th style="white-space: nowrap;">Snf</th>
            <th style="white-space: nowrap;">TS</th>
            <th style="white-space: nowrap;"> </th>
            <th width="10%" style="white-space: nowrap;">Lrs</th>
            <th width="10%" style="white-space: nowrap;">TS</th>
            <th width="10%" style="white-space: nowrap;">TS Amt</th>
            <th width="10%" style="white-space: nowrap;">Lrs Amt</th>
            <th width="10%" style="white-space: nowrap;">Total Amt</th>
            <th style="white-space: nowrap;"> </th>
            <th width="10%" style="white-space: nowrap;">Lrs</th>
            <th width="10%" style="white-space: nowrap;">TS</th>
            <th width="10%" style="white-space: nowrap;">TS Amt</th>
            <th width="10%" style="white-space: nowrap;">Lrs Amt</th>
            <th width="10%" style="white-space: nowrap;">Total Amt</th>
            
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

         
                  $('#pre_load').hide();
                   $('#pre_load1').hide();
                  $('#card-pre').show();
            }




$("#get_details").click(function () {
    
     var c_value = document.getElementById('c_id').value;
     var w_value = document.getElementById('w_id').value;
     var c_id= $('#centers').find('option[value="' +c_value + '"]').attr('id');
     var w_id= $('#weekgrp').find('option[value="' +w_value + '"]').attr('id');


$('#col_center_name').text('Collection Center Name : '+c_value);
$('#col_center_code').text('Center Code : '+c_id);
$('#col_period').text('Collection Period : '+w_value);

if(c_id>0 && w_id>0)
{

var receptionquerytype = "nano_comparision_report";
$('#card-pre').hide();
$('#pre_load').show();
$.ajax({
               url: 'nano/reception_data.php',
               type: 'POST',
               data: {
                    c_id:c_id,
                    w_id:w_id,
                    w_value:w_value,
                    receptionquerytype:receptionquerytype},
               success: function(data) {
                  $('#getresult').html(data);
                    $('#card-pre').show();
$('#pre_load').hide();
               },
                error: function(error) {
                  alert(eval(error));
               }
            });
}
else
{
  document.getElementById('c_id').focus();
}


});



// <?php include 'datatable_script.php';?>

            </script>
     
    </body>
</html>
