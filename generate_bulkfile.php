<?php 
$page_id = 15;
$export_title='Generate Bulkfile';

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
                      <div class="row">
        <div class="text-center"><strong class="test"><i class="fa fa-list"></i><?php echo $export_title;?></strong></div>
        <hr>
    <form name="g_bill" id="g_bill" action="print_bulkfile.php" method="post" target="_blank" autocomplete="off">

   <div class="row g_d">
        <div class="col-md-2 p-2 "><label for="s_center" class="form-label  float-end g_d mt-2 fw-bold">Select Week Group</label></div>
        <div class="col-md-2 p-2 ">
            <input list="wkgrp" class="form-control g_d" name="wg_id" id="wg_id" required onfocus='this.value=""' onchange="get_weekid(this.value)"></div>
       
        <div class="col-md-2 p-2 "><label for="s_center" class="form-label float-end  g_d mt-2 fw-bold">Select Center</label></div>
        <div class="col-md-2 p-2 ">
            <input list="centers" class="form-control g_d" name="c_id" id="c_id" required onfocus='this.value=""' onchange="get_centerid(this.value)"></div>
        <div class="col-md-2 p-2  align-items-start"><button class="btn  btn-sm btn-primary g_d" id="get_details" name="get_details" >GET DETAILS</button>
        </div>
        <div class="col-md-2 p-2  align-items-start">
            <input type="hidden" class="form-control g_d" name="week_id" id="week_id" readonly>
            <input type="hidden" class="form-control g_d" name="center_id" id="center_id" readonly>
        </div>
        </div>
    </div>
   </form>
    
    <datalist id="centers">
  
</datalist> 
<datalist id="wkgrp">
  
</datalist> 
  </div>
   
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
                
        wkgrp();
        center();
      
    
           
            }
function get_weekid(e)
{
    
    document.getElementById('week_id').value = $('#wkgrp').find('option[value="' +e + '"]').attr('id');

}
function get_centerid(e)
{
    
    document.getElementById('center_id').value = $('#centers').find('option[value="' +e + '"]').attr('id');

}
function center()
{

var gb_querytype = "getcenter";
        $.ajax({
               url: 'generate_bill/gb_data.php',
               type: 'POST',
               data: {gb_querytype: gb_querytype},
               success: function(data) {
                  $('#centers').html(data); 
               },
                error: function(error) {
                  alert(eval(error));
               }
            });

}
function wkgrp()
{

var gb_querytype = "getwg";
        $.ajax({
               url: 'generate_bill/gb_data.php',
               type: 'POST',
               data: {gb_querytype: gb_querytype},
               success: function(data) {
                  $('#wkgrp').html(data);
                  $('#pre_load').hide();

    $('#card-pre').show(); 
               },
                error: function(error) {
                  alert(eval(error));
               }
            });
 
}
 

            </script>
     
    </body>
</html>
