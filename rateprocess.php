<?php 
$page_id = 999;
$export_title = "Rate Process";
include("controller_db/controller_db.php");
include 'check_token.php';
$d1 = date('Y-m-d',strtotime('today'));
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
                <div class="card-header text-center">
    
    <strong class="test "><i class="fa fa-list"></i> <?php echo $export_title;?></strong> 
  </div>
  <div class="card-body">
    <div class="text-center"  id="spinner" >
  <div class="spinner-border" role="status">
    
  </div>
  <p>Loading... Please Wait....</p>
</div>
        <form name="form" id="form" action="temp_process.php" method="post" target="_blank" enctype="multipart/form-data" autocomplete="off">
    <div class="container row" id="spinnerfade">
         <div class="col-md-4">
                  <div class="input-group input-group-sm mb-3">
                     <div class="input-group-prepend">
                        <span class="input-group-text" id="inputGroup-sizing-sm">Week Group</span>
                     </div>
                     <input type="hidden" name="week_id" id="week_id" readonly>
                     <input type="hidden" name="center_id" id="center_id" readonly>
                     <input type="hidden" name="rc_id" id="rc_id" readonly>
                      <input list="wkgrp" class="form-control g_d" name="wg_id" id="wg_id" required onfocus='this.value=""' onchange="get_weekid(this.value)">

                     <datalist id="wkgrp"></datalist>
                  </div>
               </div>

              
               <div class="col-md-3">
                     <div class="input-group input-group-sm mb-3">
                        <div class="input-group-prepend">
                           <span class="input-group-text" id="inputGroup-sizing-sm">Center</span>
                        </div>
                       <input list="centers" class="form-control form-control-sm g_d" name="c_id" id="c_id"  required onfocus='this.value=""' onchange='get_rc(this.value)'>
                       <datalist id="centers" ></datalist>
                     </div>
                  </div>
                  <div class="col-md-3">
                     <div class="input-group input-group-sm mb-3" id="rc_list">

                        <div class="input-group-prepend">
                           <span class="input-group-text" id="inputGroup-sizing-sm">Rate Chart</span>
                        </div>
                        <input list="r_id_options1" class="form-control form-control-sm g_d" name="r_id" id="r_id" required onfocus='this.value=""' onchange='get_rcid(this.value)'>
                        <datalist id="r_id_options1"></datalist>
                     </div>
                  </div>
                  <div class="col-md-2">
                     <div class="input-group input-group-sm mb-3">
                          <button type="submit" class="btn btn-primary btn-lg proc_btn" id="proc_btn">Get Data</button>
                     </div>
                  </div>
     </div>
              </form>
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
        <script src="js/jquery-3.5.1.js"></script>
        <script src="js/jquery.dataTables.min.js"></script>
        <script src="js/dataTables.bootstrap5.min.js"></script>
        <script src="js/custom.js"></script>

<script src="js/dataTables.buttons.min.js"></script>
<script src="js/jszip.min.js"></script>
<script src="js/pdfmake.min.js"></script>
<script src="js/vfs_fonts.js"></script>
<script src="js/buttons.html5.min.js"></script>
<script src="js/buttons.print.min.js"></script>

        <script type="text/javascript">

            window.onload = function() {
                <?php include 'onpageload_script.php';?>

    <?php include "onpageload_script.php"; ?>

                 $('#spinner').hide();
                wkgrp();
                center();

}

function get_weekid(e)
{
    var week_id= $('#wkgrp').find('option[value="' +e + '"]').attr('id');
document.getElementById('week_id').value = week_id;
}
function get_rcid(e)
{
    var week_id= $('#r_id_options1').find('option[value="' +e + '"]').attr('id');
document.getElementById('rc_id').value = week_id;
}



function center()
{
      var agentquerytype = "getcenter";
        $.ajax({
               url: 'agent/agent_data.php',
               type: 'POST',
               data: {agentquerytype: agentquerytype},
               success: function(data) {               
                  $('#centers').html(data); 
                        $('#pre_load').hide();
    $('#card-pre').show();
     $('#wg_id').focus();
                 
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
                  
               },
                error: function(error) {
                  alert(eval(error));
               }
            });
 
}
function get_rc(e)
{
    var center_id= $('#centers').find('option[value="' +e + '"]').attr('id');
document.getElementById('center_id').value = center_id;

    $('#r_id').val('');
     $('#r_id').attr('disabled','disabled');
     $('#r_id').val('');
     $('#a_id').attr('disabled','disabled');
     $('#addform').attr('disabled','disabled');
     $('#addbtn').hide();
     $('#spinnerfade').hide();
     $('#spinner').show();
     if (center_id==0) {
        
        $('#rc_list').show();
        $('#r_id').attr('required',true);

     }
     else{
         $('#rc_list').hide();
         $('#r_id').attr('required',false);

     }


    var rcquerytype = "getcenterrclist";
    var c_value = e;
    var g_c_id= $('#centers').find('option[value="' +c_value + '"]').attr('id');
  $.ajax({
                  url: 'rate_chart/rc_data.php',
                  type: 'POST',
                  data: {rcquerytype:rcquerytype,
                    g_c_id:g_c_id},
                  success: function(data) {

                      $('#r_id_options1').html(data);
                      $('#r_id').attr('disabled',false); 
                      $('#a_id').attr('disabled',false);
                       $('#spinner').hide();
                       $('#spinnerfade').show(); 
                     
     $('#card-pre').show();
$('#pre_load').hide();

                  },
                   error: function() {
                     alert('Something is wrong');
                  }
               });
}

        </script>
    </body>
</html>
