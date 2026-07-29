<?php 
$page_id = 21;
$export_title = "Deduction";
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
                      <input list="wkgrp" class="form-control g_d" name="wg_id" id="wg_id" required onfocus='this.value=""' onchange="get_weekid(this.value)">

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
                        <input list="r_id_options1" class="form-control form-control-sm g_d" name="r_id" id="r_id" required onfocus='this.value=""'>
                        <datalist id="r_id_options1"></datalist>
                     </div>
                  </div>
                  <div class="col-md-3">
                     <div class="input-group input-group-sm mb-3">
                          <button type="submit" class="btn btn-primary proc_btn" id="proc_btn">Get Data</button>
                     </div>
                  </div>
     </div>
              </form>

              <form name="f1" id="f1">
  <table id="datatable1" class="table table-striped " style="width:100%">
    
        <thead>
           <tr>
    <th align="center"><strong>Agent Code</strong></th>
    <th align="center"><strong>Agent name</strong></th>
    <th align="center"><strong>Feed</strong></th>
    <th align="center"><strong>Loan</strong></th>
    <th align="center"><strong>AI</strong></th>
    <th align="center"><strong>Others</strong></th>
  </tr>
        </thead>
        <tbody id="getresult">
            
        </tbody>
        
    </table>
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
$('#f1').on('keydown', 'input, select', function(e) {
      if (e.key === "Enter") {
        var self = $(this), form = self.parents('form:eq(0)'), focusable, next;
        focusable = form.find('input').filter(':visible').not(':input[readonly]');
        next = focusable.eq(focusable.index(this)+1);
        if (next.length) {
          next.select();
            next.focus();
        } 
        return false;
    }
});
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
    var advancequerytype='deduction';
    var wg_value = document.getElementById('wg_id').value;
    var wg_id =$('#wkgrp').find('option[value="'+wg_value +'"]').attr('id');
    var c_value = document.getElementById('c_id').value;
    var c_id= $('#centers').find('option[value="'+c_value +'"]').attr('id');
    var r_value = document.getElementById('r_id').value;
    var r_id= $('#r_id_options1').find('option[value="'+r_value +'"]').attr('id');
        $.ajax({
               url: 'advance/advance_data.php',
               type: 'POST',
               data: {
                advancequerytype:advancequerytype,
                wg_value:wg_value,
                wg_id:wg_id,
                c_value:c_value,
                c_id:c_id,
                r_value:r_value,
                r_id:r_id
                },
               success: function(data) {
               $('#getresult').html(data); 
               sum();
                $('#spinnerfade').show();
                $('#spinner').hide();
               },
                error: function() {
                  alert('Something is wrong');
               }
            });
});

function calc(e,f)
{
advancequerytype = "deduction_update"
    var c_id = document.getElementById('center_id').value;
    var wd_id = document.getElementById('week_group').value;
    const up_data = e.split('-');
    var update_for = up_data[0];
    var update_to = up_data[1];
    var update_value = f;
    $.ajax({
               url: 'advance/advance_data.php',
               type: 'POST',
               data: {
                advancequerytype:advancequerytype,                
                c_id:c_id,
                wd_id:wd_id,
                update_for:update_for,
                update_to:update_to,
                update_value:update_value,                
                },
               success: function(data) {
               $('#update').toast('show');
               sum();
               },
                error: function() {
                  alert('Something is wrong');
               }
            });

}
function sum()
{
var total = 0.00;
$(".feed").each(function(){
  total += parseFloat(this.value);
});
  document.getElementById('sum_feed').value = total;
total = 0.00;
$(".loan").each(function(){
    total += parseFloat(this.value);
});
  document.getElementById('sum_loan').value = total;
total = 0.00;
$(".ai").each(function(){
    total += parseFloat(this.value);
});
  document.getElementById('sum_ai').value = total;
total = 0.00;
$(".others").each(function(){
    total += parseFloat(this.value);
});
  document.getElementById('sum_others').value = total;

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

        </script>
    </body>
</html>
