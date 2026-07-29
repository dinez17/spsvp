<?php 
$d1 = date('Y-m-d',strtotime('today'));
$page_id = 14;
$export_title = "Proc Analysis II";
$export_column = "0,1,3,4,5,6,7,8,9,10,11,12,13,14,15,16";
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
                <div class="card-header text-center">
    
    <strong class="test"><i class="fa fa-list"></i> <?php echo $export_title;?></strong> 
  </div>
  <div class="card-body">
    <div class="text-center"  id="spinner" >
  <div class="spinner-border" role="status">
    
  </div>
  <p>Loading... Please Wait....</p>
</div>
        <form name="form" id="form" enctype="multipart/form-data">
    <div class="container row" id="spinnerfade">
         <div class="col-md-3">
                  <div class="input-group input-group-sm mb-3">
                     <div class="input-group-prepend">
                        <span class="input-group-text" id="inputGroup-sizing-sm">Week Group</span>
                     </div>
                      <input list="wkgrp" class="form-control g_d" name="wg_id" id="wg_id" required onfocus='this.value=""'>

                     <datalist id="wkgrp"></datalist>
                  </div>
               </div>

              
               <div class="col-md-3">
                     <div class="input-group input-group-sm mb-3">
                        <div class="input-group-prepend">
                           <span class="input-group-text" id="inputGroup-sizing-sm">Center</span>
                        </div>
                       <input list="centers" class="form-control form-control-sm g_d" name="c_id" id="c_id"  required onfocus='this.value=""' onchange='get_route1(this.value)'>
                       <datalist id="centers" ></datalist>
                     </div>
                  </div>
                  <div class="col-md-3">
                     <div class="input-group input-group-sm mb-3">

                        <div class="input-group-prepend">
                           <span class="input-group-text" id="inputGroup-sizing-sm">Route</span>
                        </div>
                        <input list="r_id_options1" class="form-control form-control-sm g_d" name="r_id" id="r_id" required onfocus='this.value=""' onchange='get_agent(this.value)'>
                        <datalist id="r_id_options1"></datalist>
                     </div>
                  </div>
                  <div class="col-md-3">
                     <div class="input-group input-group-sm mb-3">
                        <div class="input-group-prepend">
                           <span class="input-group-text" id="inputGroup-sizing-sm">Agent</span>
                        </div>
                          <input list="agent_option" class="form-control form-control-sm g_d" name="a_id" id="a_id" required onfocus='this.value=""'>
                          <datalist id="agent_option"></datalist>
                          <button type="submit" class="btn btn-primary proc_btn" id="proc_btn">Get Data</button>
                     </div>
                  </div>
     </div>
              </form>
  <table id="datatable1" class="table table-striped " style="width:100%">
    <div class="text-center fw-bold" id="dt_massage"></div>
    
        <thead>
            <tr>
                   
                <th>Date</th>
                <th>Sess</th>
                <th>Type</th>
                <th>Cans</th>
                <th>Kgs</th>
                <th>Ltrs</th>
                <th>fat</th>
                <th>Snf</th>
                <th> Amt</th>
                <th>Sess</th>
                <th>Type</th>
                <th>Cans</th>
                <th>Kgs</th>
                <th>Ltrs</th>
                <th>fat</th>
                <th>Snf</th>
                <th> Amt</th>
            </tr>
        </thead>
        <tbody id="getresult">
            
        </tbody>
        
    </table>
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

<?php include "onpageload_script.php"; ?>

                 $('#spinner').hide();
                wkgrp();
                center();

}

$("#form").submit(function(form) {
    event.preventDefault();
    var table = $('#datatable1').DataTable();
     table.destroy();
        $('#spinnerfade').hide();
     $('#spinner').show();
    var procquerytype='proc_2';
    var wg_value = document.getElementById('wg_id').value;
    var wg_id =$('#wkgrp').find('option[value="'+wg_value +'"]').attr('id');
    var c_value = document.getElementById('c_id').value;
    var c_id= $('#centers').find('option[value="'+c_value +'"]').attr('id');
    var r_value = document.getElementById('r_id').value;
    var r_id= $('#r_id_options1').find('option[value="'+r_value +'"]').attr('id');
    var a_value = document.getElementById('a_id').value;
    var a_id= $('#agent_option').find('option[value="'+a_value +'"]').attr('id');
    var message =c_value+'/'+a_value;
    var mtype = 'CM';
     $.ajax({
               url: 'proc/proc_data.php',
               type: 'POST',
               data: {
                procquerytype:procquerytype,
                wg_value:wg_value,
                wg_id:wg_id,
                c_value:c_value,
                c_id:c_id,
                r_value:r_value,
                r_id:r_id,
                a_value:a_value,
                a_id:a_id,
                mtype:mtype
                },
               success: function(data) {
               $('#getresult').html(data); 
               datatableresult(message);
               $('#dt_massage').text(message);
                $('#spinnerfade').show();
                $('#spinner').hide();
               },
                error: function() {
                  alert('Something is wrong');
               }
            });
});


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
function get_route1(e)
{
    $('#r_id').val('');
     $('#r_id').attr('disabled','disabled');
     $('#r_id').val('');
     $('#a_id').attr('disabled','disabled');
     $('#addform').attr('disabled','disabled');
     $('#addbtn').hide();
     $('#spinnerfade').hide();
     $('#spinner').show();


    var receptionquerytype = "get_route";
    var c_value = e;
    var c_id= $('#centers').find('option[value="' +c_value + '"]').attr('id');
    
  $.ajax({
                  url: 'reception/reception_data.php',
                  type: 'POST',
                  data: {receptionquerytype:receptionquerytype,
                    c_id:c_id},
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

function get_agent(e){
           $('#a_id').attr('disabled','disabled');
           $('#spinnerfade').hide();
           $('#spinner').show();


            var receptionquerytype= "get_agent";
            var route_value=e;
            var rec_r_id= $('#r_id_options1').find('option[value="' +route_value+ '"]').attr('id');
            var center_value= document.getElementById('c_id').value;
            var rec_c_id= $('#centers').find('option[value="' +center_value+ '"]').attr('id');
            $.ajax({
               url: 'reception/reception_data.php',
               type: 'POST',
               data: {receptionquerytype: receptionquerytype,
                rec_r_id: rec_r_id,
                rec_c_id:rec_c_id
               },
               success: function(data) {
                if(data=='')
                {
                    alert('No Agents on that Route');
                       $('#proc_btn').attr('disabled','disabled');


                }
                else
                {
                 $('#agent_option').html(data); 
                 $('#a_id').attr('disabled',false);
                 $('#proc_btn').attr('disabled',false);
                }
                 $('#spinnerfade').show();
                $('#spinner').hide();


               },
                error: function(error) {
                  alert(eval(error));
               }
            });
          


}

<?php include 'datatable_script.php';?>

        </script>
    </body>
</html>
