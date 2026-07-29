<?php 
$page_id = 8;
$export_title = " Rate Chart Details";
$export_column = "0,1,2";
$datatable_url = "rate_chart/rc_data.php";

include("controller_db/controller_db.php");
include 'check_token.php';
include 'select_center.php';
   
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
        <div class="col-md-9"><strong class="test"><i class="fa fa-list"></i><?php echo $export_title;?></strong></div>
              <div class="col-md-3">  <button class="btn float-end btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addrcmodal">Add Rate Chart</button> </div>
    </div>
    
   
  </div>
  <div class="card-body  " id="select-center">
           <div class="text-center"  id="pre_load1" >
  <div class="spinner-border" role="status">
    
  </div>
  <p>Loading... Please Wait....</p>
</div>
  <div class="card-body " id="route_result">
    
  <table id="datatable1" class="table table-striped" style="width:100%">
        <thead>
            <tr>
                <th  scope="col">RC Date</th>
                <th  scope="col">RC Code</th>
                <th scope="col">RC Type</th>
                <th scope="col">CM Inc.</th>
                <th scope="col">BM Inc.</th>
                <th scope="col" class="text-center">Action</th>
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
       include 'rate_chart/rc_modal.php';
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

                var center = sessionStorage.getItem("center");
                getdetails();
                  $('#pre_load').hide();
                   $('#pre_load1').hide();
                   $('#route_result').hide();
    $('#card-pre').show();
    

    $('#addrcmodal').on('keydown', 'input, select', function(e) {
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
           
            }

$('#addrcmodal').on('shown.bs.modal', function () {
    $('#rc_code').focus();
});

function getdetails () {
    var table = $('#datatable1').DataTable();
     table.destroy();
      var g_center='P001-PLANT';
      var g_c_id= 0;
   $(".g_d").hide();
    $('#route_result').hide();
    $('#pre_load1').show();

var rcquerytype = "getcenterrc";

$.ajax({
               url: 'rate_chart/rc_data.php',
               type: 'POST',
               data: {rcquerytype: rcquerytype,
                g_c_id: g_c_id},
               success: function(data) {
                  $('#getresult').html(data); 
                  datatableresult();
                      $('#pre_load1').hide();

                  $('.g_d').show(); 
                  $('#route_result').show();    
               },
                error: function(error) {
                  alert(eval(error));
               }
            });


}

<?php include 'datatable_script.php';?>



function rc_set_default(e,f)
{
    var rcquerytype = "set_default";
    var e_rc_id = e;
    var e_rc_c_id = f;
if(confirm('Are you sure to Change Default Rate Chart?'))
           {
$.ajax({
               url: 'rate_chart/rc_query.php',
               type: 'POST',
               data: {rcquerytype: rcquerytype,
                e_rc_id:e_rc_id,
                e_rc_c_id:e_rc_c_id},
               success: function(data) {
                  getdetails(); 
               },
                error: function(error) {
                  alert(eval(error));
               }
            });
}

}
function rc_open(e,f)
{
   
    window.open('rc_view.php?rc_id='+e+'&rc_center='+f,'winname','directories=no,titlebar=no,toolbar=no,location=no,status=no,menubar=no,scrollbars=no,resizable=no');

}
$("#add_route").submit(function(form) {
        var rcquerytype = "insert";
       
var rc_code = document.getElementById('rc_code').value;
var rc_type = document.getElementById('rc_type').value;
var rc_center_code = document.getElementById('rc_center_code').value;
var rc_c_id= $('#centers').find('option[value="' +rc_center_code + '"]').attr('id');
var f_min_1 = document.getElementById('f_min_1').value;
var f_min_2 = document.getElementById('f_min_2').value;
var f_min_3 = document.getElementById('f_min_3').value;
var f_min_4 = document.getElementById('f_min_4').value;
var f_min_5 = document.getElementById('f_min_5').value;
var f_min_6 = document.getElementById('f_min_6').value;
var f_min_7 = document.getElementById('f_min_7').value;
var f_min_8 = document.getElementById('f_min_8').value;
var f_min_9 = document.getElementById('f_min_9').value;
var f_min_10 = document.getElementById('f_min_10').value;
var f_min_11 = document.getElementById('f_min_11').value;
var f_min_12 = document.getElementById('f_min_12').value;
var f_min_13 = document.getElementById('f_min_13').value;
var f_min_14 = document.getElementById('f_min_14').value;
var f_min_15 = document.getElementById('f_min_15').value;

var f_max_1 = document.getElementById('f_max_1').value;
var f_max_2 = document.getElementById('f_max_2').value;
var f_max_3 = document.getElementById('f_max_3').value;
var f_max_4 = document.getElementById('f_max_4').value;
var f_max_5 = document.getElementById('f_max_5').value;
var f_max_6 = document.getElementById('f_max_6').value;
var f_max_7 = document.getElementById('f_max_7').value;
var f_max_8 = document.getElementById('f_max_8').value;
var f_max_9 = document.getElementById('f_max_9').value;
var f_max_10 = document.getElementById('f_max_10').value;
var f_max_11 = document.getElementById('f_max_11').value;
var f_max_12 = document.getElementById('f_max_12').value;
var f_max_13 = document.getElementById('f_max_13').value;
var f_max_14 = document.getElementById('f_max_14').value;
var f_max_15 = document.getElementById('f_max_15').value;

var snf_min_1 = document.getElementById('snf_min_1').value;
var snf_min_2 = document.getElementById('snf_min_2').value;
var snf_min_3 = document.getElementById('snf_min_3').value;
var snf_min_4 = document.getElementById('snf_min_4').value;
var snf_min_5 = document.getElementById('snf_min_5').value;
var snf_min_6 = document.getElementById('snf_min_6').value;
var snf_min_7 = document.getElementById('snf_min_7').value;
var snf_min_8 = document.getElementById('snf_min_8').value;
var snf_min_9 = document.getElementById('snf_min_9').value;
var snf_min_10 = document.getElementById('snf_min_10').value;
var snf_min_11 = document.getElementById('snf_min_11').value;
var snf_min_12 = document.getElementById('snf_min_12').value;
var snf_min_13 = document.getElementById('snf_min_13').value;
var snf_min_14 = document.getElementById('snf_min_14').value;
var snf_min_15 = document.getElementById('snf_min_15').value;

var snf_max_1 = document.getElementById('snf_max_1').value;
var snf_max_2 = document.getElementById('snf_max_2').value;
var snf_max_3 = document.getElementById('snf_max_3').value;
var snf_max_4 = document.getElementById('snf_max_4').value;
var snf_max_5 = document.getElementById('snf_max_5').value;
var snf_max_6 = document.getElementById('snf_max_6').value;
var snf_max_7 = document.getElementById('snf_max_7').value;
var snf_max_8 = document.getElementById('snf_max_8').value;
var snf_max_9 = document.getElementById('snf_max_9').value;
var snf_max_10 = document.getElementById('snf_max_10').value;
var snf_max_11 = document.getElementById('snf_max_11').value;
var snf_max_12 = document.getElementById('snf_max_12').value;
var snf_max_13 = document.getElementById('snf_max_13').value;
var snf_max_14 = document.getElementById('snf_max_14').value;
var snf_max_15 = document.getElementById('snf_max_15').value;

var rc_rate_1 = document.getElementById('rc_rate_1').value;
var rc_rate_2 = document.getElementById('rc_rate_2').value;
var rc_rate_3 = document.getElementById('rc_rate_3').value;
var rc_rate_4 = document.getElementById('rc_rate_4').value;
var rc_rate_5 = document.getElementById('rc_rate_5').value;
var rc_rate_6 = document.getElementById('rc_rate_6').value;
var rc_rate_7 = document.getElementById('rc_rate_7').value;
var rc_rate_8 = document.getElementById('rc_rate_8').value;
var rc_rate_9 = document.getElementById('rc_rate_9').value;
var rc_rate_10 = document.getElementById('rc_rate_10').value;
var rc_rate_11 = document.getElementById('rc_rate_11').value;
var rc_rate_12 = document.getElementById('rc_rate_12').value;
var rc_rate_13 = document.getElementById('rc_rate_13').value;
var rc_rate_14 = document.getElementById('rc_rate_14').value;
var rc_rate_15 = document.getElementById('rc_rate_15').value;

var ts_min_1 = document.getElementById('ts_min_1').value;
var ts_min_2 = document.getElementById('ts_min_2').value;
var ts_min_3 = document.getElementById('ts_min_3').value;
var ts_min_4 = document.getElementById('ts_min_4').value;
var ts_min_5 = document.getElementById('ts_min_5').value;
var ts_min_6 = document.getElementById('ts_min_6').value;
var ts_min_7 = document.getElementById('ts_min_7').value;
var ts_min_8 = document.getElementById('ts_min_8').value;
var ts_min_9 = document.getElementById('ts_min_9').value;
var ts_min_10 = document.getElementById('ts_min_10').value;
var ts_min_11 = document.getElementById('ts_min_11').value;
var ts_min_12 = document.getElementById('ts_min_12').value;
var ts_min_13 = document.getElementById('ts_min_13').value;
var ts_min_14 = document.getElementById('ts_min_14').value;
var ts_min_15 = document.getElementById('ts_min_15').value;

var ts_max_1 = document.getElementById('ts_max_1').value;
var ts_max_2 = document.getElementById('ts_max_2').value;
var ts_max_3 = document.getElementById('ts_max_3').value;
var ts_max_4 = document.getElementById('ts_max_4').value;
var ts_max_5 = document.getElementById('ts_max_5').value;
var ts_max_6 = document.getElementById('ts_max_6').value;
var ts_max_7 = document.getElementById('ts_max_7').value;
var ts_max_8 = document.getElementById('ts_max_8').value;
var ts_max_9 = document.getElementById('ts_max_9').value;
var ts_max_10 = document.getElementById('ts_max_10').value;
var ts_max_11 = document.getElementById('ts_max_11').value;
var ts_max_12 = document.getElementById('ts_max_12').value;
var ts_max_13 = document.getElementById('ts_max_13').value;
var ts_max_14 = document.getElementById('ts_max_14').value;
var ts_max_15 = document.getElementById('ts_max_15').value;
var bm_rate = document.getElementById('bm_rate').value;
var sm_rate = document.getElementById('sm_rate').value;
var cm_inc = document.getElementById('cm_inc').value;
var bm_inc = document.getElementById('bm_inc').value;
         $.ajax({
               url: 'rate_chart/rc_query.php',
               type: 'POST',
               data: {rcquerytype: rcquerytype,
                        rc_code:rc_code,
                        rc_type:rc_type,
                        rc_c_id:rc_c_id,
                        f_min_1:f_min_1,
                        f_min_2:f_min_2,
                        f_min_3:f_min_3,
                        f_min_4:f_min_4,
                        f_min_5:f_min_5,
                        f_min_6:f_min_6,
                        f_min_7:f_min_7,
                        f_min_8:f_min_8,
                        f_min_9:f_min_9,
                        f_min_10:f_min_10,
                        f_min_11:f_min_11,
                        f_min_12:f_min_12,
                        f_min_13:f_min_13,
                        f_min_14:f_min_14,
                        f_min_15:f_min_15,
                        f_max_1:f_max_1,
f_max_2:f_max_2,
f_max_3:f_max_3,
f_max_4:f_max_4,
f_max_5:f_max_5,
f_max_6:f_max_6,
f_max_7:f_max_7,
f_max_8:f_max_8,
f_max_9:f_max_9,
f_max_10:f_max_10,
f_max_11:f_max_11,
f_max_12:f_max_12,
f_max_13:f_max_13,
f_max_14:f_max_14,
f_max_15:f_max_15,
snf_min_1:snf_min_1,
snf_min_2:snf_min_2,
snf_min_3:snf_min_3,
snf_min_4:snf_min_4,
snf_min_5:snf_min_5,
snf_min_6:snf_min_6,
snf_min_7:snf_min_7,
snf_min_8:snf_min_8,
snf_min_9:snf_min_9,
snf_min_10:snf_min_10,
snf_min_11:snf_min_11,
snf_min_12:snf_min_12,
snf_min_13:snf_min_13,
snf_min_14:snf_min_14,
snf_min_15:snf_min_15,
snf_max_1:snf_max_1,
snf_max_2:snf_max_2,
snf_max_3:snf_max_3,
snf_max_4:snf_max_4,
snf_max_5:snf_max_5,
snf_max_6:snf_max_6,
snf_max_7:snf_max_7,
snf_max_8:snf_max_8,
snf_max_9:snf_max_9,
snf_max_10:snf_max_10,
snf_max_11:snf_max_11,
snf_max_12:snf_max_12,
snf_max_13:snf_max_13,
snf_max_14:snf_max_14,
snf_max_15:snf_max_15,
rc_rate_1:rc_rate_1,
rc_rate_2:rc_rate_2,
rc_rate_3:rc_rate_3,
rc_rate_4:rc_rate_4,
rc_rate_5:rc_rate_5,
rc_rate_6:rc_rate_6,
rc_rate_7:rc_rate_7,
rc_rate_8:rc_rate_8,
rc_rate_9:rc_rate_9,
rc_rate_10:rc_rate_10,
rc_rate_11:rc_rate_11,
rc_rate_12:rc_rate_12,
rc_rate_13:rc_rate_13,
rc_rate_14:rc_rate_14,
rc_rate_15:rc_rate_15,
ts_min_1:ts_min_1,
ts_min_2:ts_min_2,
ts_min_3:ts_min_3,
ts_min_4:ts_min_4,
ts_min_5:ts_min_5,
ts_min_6:ts_min_6,
ts_min_7:ts_min_7,
ts_min_8:ts_min_8,
ts_min_9:ts_min_9,
ts_min_10:ts_min_10,
ts_min_11:ts_min_11,
ts_min_12:ts_min_12,
ts_min_13:ts_min_13,
ts_min_14:ts_min_14,
ts_min_15:ts_min_15,
ts_max_1:ts_max_1,
ts_max_2:ts_max_2,
ts_max_3:ts_max_3,
ts_max_4:ts_max_4,
ts_max_5:ts_max_5,
ts_max_6:ts_max_6,
ts_max_7:ts_max_7,
ts_max_8:ts_max_8,
ts_max_9:ts_max_9,
ts_max_10:ts_max_10,
ts_max_11:ts_max_11,
ts_max_12:ts_max_12,
ts_max_13:ts_max_13,
ts_max_14:ts_max_14,
ts_max_15:ts_max_15,
                        bm_rate:bm_rate,
                        sm_rate:sm_rate,
                        cm_inc:cm_inc,
                        bm_inc:bm_inc
                    },
               success: function(data) {
                sessionStorage.setItem("reloading", "insert");

                sessionStorage.setItem("center", data);
                    document.location.reload();    
               },
                error: function() {
                  alert('Something is wrong');
               }
            });
       });

      

            </script>
     
    </body>
</html>
