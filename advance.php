`<?php 
$page_id = 999;
$export_title = "Loan Details";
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

  <table id="datatable1" class="table table-striped " style="width:100%">
    
        <thead>
           <tr>
    <th align="center"><strong>Agent Code</strong></th>
    <th align="center"><strong>Agent name</strong></th>
    <th align="center"><strong>Loan OutStanding</strong></th>
    <th align="center"><strong>EMI Amount</strong></th>
    <th width="300px" align="center"><strong>Action</strong></th>
  </tr>
        </thead>
        <tbody id="getresult">
            
        </tbody>
        <tr>
                  <td colspan=5 align=center></td></tr>
    </table>
  </div>
</div>
        </div>
     
         <!-- Footer-->
       <?php 
       include 'advance/advance_modal.php';
       include 'footer.php';
       ?>
        <!-- Bootstrap core JS-->
        <script src="js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
        <script src="js/custom.js"></script>
        <script src="js/jquery-3.5.1.js"></script>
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
               $('#save_adv').hide();

                <?php include 'onpageload_script.php';?>

    <?php include "onpageload_script.php"; ?>

                 $('#spinner').hide();
                wkgrp();
                center();

}

function sum()
{
var total = 0.00;
$(".aclosingbal").each(function(){
  total += parseFloat(this.value);
});
  document.getElementById('sum_adv_amt').innerHTML = total;
total = 0.00;
$(".aemi").each(function(){
    total += parseFloat(this.value);
});
  document.getElementById('sum_emi').innerHTML = total;

}

function loan_deposit(e)
{
    document.getElementById('l_acode').value = document.getElementById('acode['+e+']').value;
    document.getElementById('l_aname').value = document.getElementById('aname['+e+']').value;
    document.getElementById('prev_loan').value = document.getElementById('aclosingbal['+e+']').value;
    document.getElementById('l_c_id').value = document.getElementById('center_id').value;
}

function loan_emi(e)
{
    document.getElementById('e_acode').value = document.getElementById('acode['+e+']').value;
    document.getElementById('e_aname').value = document.getElementById('aname['+e+']').value;
    document.getElementById('emi_amt').value = document.getElementById('aemi['+e+']').value;
    document.getElementById('emi_center_id').value = document.getElementById('center_id').value;
}

function loan_adjust(e)
{
    document.getElementById('a_acode').value = document.getElementById('acode['+e+']').value;
    document.getElementById('a_aname').value = document.getElementById('aname['+e+']').value;
    document.getElementById('a_prev_loan').value = document.getElementById('aclosingbal['+e+']').value;
    document.getElementById('a_c_id').value = document.getElementById('center_id').value;
    document.getElementById('adj_loan').value = 0;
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


$("#form").submit(function(form) {
    event.preventDefault();
    var table = $('#datatable1').DataTable();
     table.destroy();
        $('#spinnerfade').hide();
     $('#spinner').show();
    var advancequerytype='advance';
    var c_value = document.getElementById('c_id').value;
    var c_id= $('#centers').find('option[value="'+c_value +'"]').attr('id');
    var r_value = document.getElementById('r_id').value;
    var r_id= $('#r_id_options1').find('option[value="'+r_value +'"]').attr('id');
        $.ajax({
               url: 'advance/advance_data.php',
               type: 'POST',
               data: {
                advancequerytype:advancequerytype,
                c_value:c_value,
                c_id:c_id,
                r_value:r_value,
                r_id:r_id
                },
               success: function(data) {
               $('#getresult').html(data); 
                sum();
               $('#save_adv').show();
                $('#spinnerfade').show();
                $('#spinner').hide();
               },
                error: function() {
                  alert('Something is wrong');
               }
            });
});


$("#advance_form").submit(function(form) {
    event.preventDefault();

    var loanquerytype='deposit';
    var l_acode = document.getElementById('l_acode').value;
var l_c_id = document.getElementById('l_c_id').value;
var new_loan = document.getElementById('new_loan').value;
var loan_date = document.getElementById('loan_date').value;
        $.ajax({
               url: 'advance/bulk_advance.php',
               type: 'POST',
               data: {
                loanquerytype:loanquerytype,
                l_acode:l_acode,
                l_c_id:l_c_id,
                new_loan:new_loan,
                loan_date:loan_date
                },
               success: function(data) {
              $("#proc_btn").click();
               },
                error: function() {
                  alert('Something is wrong');
               }
            });
});


$("#emi_modal").submit(function(form) {
    event.preventDefault();

    var loanquerytype='emi_update';
    var l_acode = document.getElementById('e_acode').value;
    var emi_amt = document.getElementById('emi_amt').value;
        $.ajax({
               url: 'advance/bulk_advance.php',
               type: 'POST',
               data: {
                loanquerytype:loanquerytype,
                l_acode:l_acode,
                emi_amt:emi_amt,
                },
               success: function(data) {
              $("#proc_btn").click();
               },
                error: function() {
                  alert('Something is wrong');
               }
            });
});

$("#adj_modal").submit(function(form) {
    event.preventDefault();
  var loanquerytype='loan_adjust';
    var l_acode = document.getElementById('a_acode').value;
var l_c_id = document.getElementById('a_c_id').value;
var adj_loan = document.getElementById('adj_loan').value;
        $.ajax({
               url: 'advance/bulk_advance.php',
               type: 'POST',
               data: {
                loanquerytype:loanquerytype,
                l_acode:l_acode,
                l_c_id:l_c_id,
                adj_loan:adj_loan,
                },
               success: function(data) {
              $("#proc_btn").click();
               },
                error: function() {
                  alert('Something is wrong');
               }
            });
});


        </script>
    </body>
</html>
