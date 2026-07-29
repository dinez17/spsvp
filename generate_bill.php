<?php 
$page_id = 11;
$export_title = "Generate Bill";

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
        <div class="text-center bg-light "><strong class="test"><?php echo $export_title;?></strong></div>
        
        </div><hr>

    <!-- <form name="g_bill" id="g_bill" action="print_bill.php" method="post" target="_blank" autocomplete="off"> -->
    <form name="g_bill" id="g_bill" action="" method="post" target="_blank" autocomplete="off">

   <div class="row g_d">

    <div class="col-md-4">
                  <div class="input-group input-group-sm mb-3">
                     <div class="input-group-prepend">
                        <span class="input-group-text" id="inputGroup-sizing-sm">SELECT WEEKGROUP</span>
                     </div>
                     <input list="wkgrp" class="form-control form-control-sm g_d" name="wg_id" id="wg_id" required onfocus='this.value=""' onchange="get_weekid(this.value)">
                  </div>
               </div>

<div class="col-md-3">
                  <div class="input-group input-group-sm mb-3">
                     <div class="input-group-prepend">
                        <span class="input-group-text" id="inputGroup-sizing-sm">Select Center</span>
                     </div>
                     <input list="centers" class="form-control form-control-sm g_d" name="c_id" id="c_id" required onfocus='this.value=""' onchange="get_centerid(this.value)">
                  </div>
               </div>
       
       <div class="col-md-3">
                  <div class="input-group input-group-sm mb-3">
                     <div class="input-group-prepend">
                        <span class="input-group-text" id="inputGroup-sizing-sm">Print Type</span>
                     </div>
                     
                     <select class="form-control form-control-sm g_d" id="print_type" name="print_type">
                       <option value="normal">NORMAL</option>
                       <option value="A5">A5</option>
                     </select>
                  </div>
               </div>
        <div class="col-md-2  align-items-start"><button class="btn  btn-sm btn-primary g_d" id="get_details" name="get_details" >GET DETAILS</button>
        </div>
        <div class="col-md-2 p-2  align-items-start">
            <input class="d-none" type="text" class="form-control g_d" name="week_id" id="week_id" readonly>
            <input class="d-none" type="text" class="form-control g_d" name="center_id" id="center_id" readonly>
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
 
const form = document.querySelector('#g_bill');
const select = document.querySelector('#print_type');

form.addEventListener('submit', function(event) {
  event.preventDefault(); // Prevent the form from submitting by default

  const selectedOption = select.value;
  // alert(selectedOption);
  if (selectedOption === 'normal') {
    form.action = 'print_bill.php';
  } else if (selectedOption === 'A5') {
    form.action = 'bill.php?p=1';
  }
// alert(form.action);
  form.submit(); // Submit the form with the updated action attribute
});

            </script>
     
    </body>
</html>
