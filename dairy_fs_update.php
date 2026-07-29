<?php 
$page_id = 19;
$export_title = "Dairy Fat/Snf Update ";
include("controller_db/controller_db.php");
include 'check_token.php';
$d1 = date('Y-m-d',strtotime('today'));
?>
<!DOCTYPE html>
<html lang="en">
   <?php include 'header.php'; ?>
    <body><input type="hidden" class="form-control conv_val" name="conv_val" id="conv_val" value="<?php echo $_SESSION["mp_session"];?>" readonly required>
        <?php include 'nav_bar.php'; ?>
        <!-- Page content-->
        <br>
        <div class="container-fluid">
            <div class="text-center bg-faded" id="pre_load"><progress id="p"  style="width:50%; color: #32be8f;" max=100><span>0</span>%</progress>
      <p>Loading... Please Wait....</p></div>
            <div class="card" id="card-pre" style="display: none;">
                <div class="card-header">
    
    <strong class="test"><i class="fa fa-list"></i> <?php echo $export_title;?></strong> 
  </div>
  <div class="card-body">
    <div class="text-center"  id="spinner" >
  <div class="spinner-border" role="status">
    
  </div>
  <p>Loading... Please Wait....</p>
</div>
        <form name="form" id="form" enctype="multipart/form-data">
    <div class="row" id="spinnerfade">
         <div class="col-md-2">
                  <div class="input-group input-group-sm mb-3">
                     <div class="input-group-prepend">
                        <span class="input-group-text" id="inputGroup-sizing-sm">Date</span>
                     </div>
                      <input type="date" class="form-control g_d" name="d_u_date" id="d_u_date" value="<?php echo $d1;?>" required  >

                     <datalist id="wkgrp"></datalist>
                  </div>
               </div>

              
               <div class="col-md-2">
                     <div class="input-group input-group-sm mb-3">
                        <div class="input-group-prepend">
                           <span class="input-group-text" id="inputGroup-sizing-sm">Center</span>
                        </div>
                       <input list="centers" class="form-control form-control-sm g_d" name="c_id" id="c_id"  required onfocus='this.value=""' onchange='get_route1(this.value)'>
                       <datalist id="centers" ><option id="0" value="P001-PLANT"></datalist>
                     </div>
                  </div>
                  <div class="col-md-2">
                     <div class="input-group input-group-sm mb-3">

                        <div class="input-group-prepend">
                           <span class="input-group-text" id="inputGroup-sizing-sm">Route</span>
                        </div>
                        <input list="r_id_options1" class="form-control form-control-sm g_d" name="r_id" id="r_id" required onfocus='this.value=""'>
                        <datalist id="r_id_options1"></datalist>
                     </div>
                  </div>
                   <div class="col-md-2">
                     <div class="input-group input-group-sm mb-3">
                        <div class="input-group-prepend">
                           <span class="input-group-text" id="inputGroup-sizing-sm">Session</span>
                        </div>
                      <select class="form-select" id="sess">
                          <option selected value="AM">AM</option>
                          <option value="PM">PM</option>
                        </select>
                     </div>
                  </div>
                   <div class="col-md-2">
                   <button class="btn btn-primary btn-sm proc_btn" type="submit" name="proc_btn" id="proc_btn">Get Data</button>
               </div>
     </div>
              </form>

              <form name="f1" id="f1">
  <table id="datatable1" class="table table-striped " style="width:100%">
    
        <thead>
           <tr>
 
    <th>Agent Code</th>
    <th>Agent name</th>
    <th>Type</th>
    <th>Kgs</th>
    <th>Litres</th>
    <th>FAT</th>
    <th>SNF</th>
    <th>Rate</th>
    <th>Amount</th>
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
                $('#pre_load').hide();

$('#card-pre').show();
     $('#wg_id').focus();
               

}

$("#form").submit(function(form) {
    event.preventDefault();
   
        $('#spinnerfade').hide();
     $('#spinner').show();
    var dairyquerytype='fatsnf';
    var d_u_date=document.getElementById('d_u_date').value;
    var c_value = document.getElementById('c_id').value;
    var c_id= $('#centers').find('option[value="'+c_value +'"]').attr('id');
    var r_value = document.getElementById('r_id').value;
    var r_id= $('#r_id_options1').find('option[value="'+r_value +'"]').attr('id');
    var sess = document.getElementById('sess').value;
        $.ajax({
               url: 'dairyupdate/dairy_data.php',
               type: 'POST',
               data: {
                dairyquerytype:dairyquerytype,
                d_u_date:d_u_date,
                sess:sess,
                c_id:c_id,
                r_id:r_id
                },
               success: function(data) {
                if(data=="")
                {
                    $('#getresult').html(data);
                $('#spinnerfade').show();
                $('#spinner').hide();
                }
                else
                {
               $('#getresult').html(data);
               sum();
                $('#spinnerfade').show();
                $('#spinner').hide();
                }
               },
                error: function() {
                  alert('Something is wrong');
               }
            });
});


function kg_update(e,f) {
    var receptionquerytype = 'dairy_fs_up_kg'
    const up_data = f.split('-');
    var update_for = up_data[0];
    var d_id = up_data[1];
    var conv_val = 1.03;
    var kgs = parseFloat(e);
    var ltrs = parseFloat(e)/parseFloat(conv_val);
    ltrs = Math.floor(ltrs*100)/100;
    var rpl = document.getElementById('up_rpl-'+d_id).innerHTML;
    document.getElementById('up_ltrs-'+d_id).value = ltrs;
    var amt = Math.floor((ltrs*rpl)*100)/100;
    document.getElementById('up_amt-'+d_id).innerHTML = amt;
    $.ajax({
               url: 'reception/reception_query.php',
               type: 'POST',
               data: {
                receptionquerytype:receptionquerytype,                
                d_id:d_id,
                kgs:kgs,
                ltrs:ltrs,
                amt:amt,
                },
               success: function(data) {
               sum();
               $('#update').toast('show');
               },
                error: function() {
                  alert('Something is wrong');
               }
            });
}

function ltr_update(e,f) {
    var receptionquerytype = 'dairy_fs_up_kg'
    const up_data = f.split('-');
    var update_for = up_data[0];
    var d_id = up_data[1];
    var conv_val = 1.03;
    var ltrs = parseFloat(e);
    var kgs = parseFloat(e)*parseFloat(conv_val);
    kgs = Math.floor(kgs*100)/100;
    var rpl = document.getElementById('up_rpl-'+d_id).innerHTML;
    document.getElementById('up_kgs-'+d_id).value = kgs;
    var amt = Math.floor((ltrs*rpl)*100)/100;
    document.getElementById('up_amt-'+d_id).innerHTML = amt;
    $.ajax({
               url: 'reception/reception_query.php',
               type: 'POST',
               data: {
                receptionquerytype:receptionquerytype,                
                d_id:d_id,
                kgs:kgs,
                ltrs:ltrs,
                amt:amt,
                },
               success: function(data) {
               sum();
               $('#update').toast('show');
               },
                error: function() {
                  alert('Something is wrong');
               }
            });
}

function fs_update(e)
{
    var receptionquerytype = 'dairy_fs_up';
     const up_data = e.split('-');
    var update_for = up_data[0];
    var d_id = up_data[1];
    var kgs=document.getElementById('up_kgs-'+d_id).value;
    var ltrs=document.getElementById('up_ltrs-'+d_id).value;
    var fat=document.getElementById('up_fat-'+d_id).value;
    var snf=document.getElementById('up_snf-'+d_id).value;
    document.getElementById('up_wfat-'+d_id).value = fat*kgs;
    document.getElementById('up_wsnf-'+d_id).value = snf*kgs;
    var c_id=document.getElementById('up_c_id-'+d_id).value;
    var type=document.getElementById('up_type-'+d_id).innerHTML;
    $.ajax({
               url: 'reception/reception_query.php',
               type: 'POST',
               data: {
                receptionquerytype:receptionquerytype,                
                d_id:d_id,
                fat:fat,
                snf:snf,
                c_id:c_id,
                type:type,
                kgs:kgs,
                ltrs:ltrs
                },
               success: function(data) {
                const r_data = data.split('-');
                document.getElementById('up_rpl-'+d_id).innerHTML = r_data[0];
                document.getElementById('up_amt-'+d_id).innerHTML = r_data[1];
                // alert(r_data);
               sum();
               $('#update').toast('show');
               },
                error: function() {
                  alert('Something is wrong');
               }
            });

}

function sum()
{

var sum_kgs = 0.00;
$(".up_kgs").each(function(){
  sum_kgs += parseFloat(this.value);
});
  document.getElementById('s_kgs').innerHTML = sum_kgs.toFixed(1);
var sum_ltrs = 0.00;
$(".up_ltrs").each(function(){
    sum_ltrs += parseFloat(this.value);
});
  document.getElementById('s_ltrs').innerHTML = sum_ltrs.toFixed(1);
var sum_wfat = 0.00;
$(".up_wfat").each(function(){
    sum_wfat += parseFloat(this.value);
});
  document.getElementById('s_fat').innerHTML = parseFloat(sum_wfat/sum_kgs).toFixed(2);
var sum_wsnf = 0.00;
$(".up_wsnf").each(function(){
    sum_wsnf += parseFloat(this.value);
});
  document.getElementById('s_snf').innerHTML = parseFloat(sum_wsnf/sum_kgs).toFixed(2);
var sum_amt = 0.00;
$(".up_amt").each(function(){
    sum_amt += parseFloat(this.value);
});
  document.getElementById('s_amt').innerHTML = parseFloat(sum_amt).toFixed(2);
  
  document.getElementById('s_rpl').innerHTML = parseFloat(sum_amt/sum_ltrs).toFixed(2);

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
