<?php 
$page_id = 10;
include("controller_db/controller_db.php");
include 'check_token.php';
$export_title = "Reception Report";
$export_column = "0,1,2,3,4,5,6,7,8,9,10,11,12,13,14";
$datatable_url = "reception/reception_data.php";
$d1 = date('Y-m-d',strtotime('today'));
$d2 = date('Y-m-d',strtotime('today'));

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
                    <strong class="test"><i class="fa fa-list"></i><?php echo $export_title;?></strong>
                    
                    <hr>
<div class="row g_d">
               <div class="col-md-3">
                  <div class="input-group input-group-sm mb-3">
                     <div class="input-group-prepend">
                        <span class="input-group-text" id="inputGroup-sizing-sm">From Date</span>
                     </div>
                     <input type="date" class="form-control form-control-sm rec_s_date" aria-label="Small" aria-describedby="inputGroup-sizing-sm" id="rec_s_date" name="rec_s_date" value="<?php echo $d1;?>" required>
                  </div>
               </div>
               <div class="col-md-3">
                  <div class="input-group input-group-sm mb-3">
                     <div class="input-group-prepend">
                        <span class="input-group-text" id="inputGroup-sizing-sm">To Date</span>
                     </div>
                     <input type="date" class="form-control form-control-sm rec_e_date" name="rec_e_date" aria-label="Small" aria-describedby="inputGroup-sizing-sm" id="rec_e_date" value="<?php echo $d2;?>" >
                  </div>
               </div>
               <div class="col-md-3">
                   <div class="input-group input-group-sm mb-3">
                       <div class="input-group-prepend">
                           <span class="input-group-text" id="inputGroup-sizing-sm">Session</span>
                       </div>
                       <select class="form-control form-control-sm text-center" id="sess" name="sess" aria_lable="Small"aria-describedby="inputGroup-sizing-sm"  >
                           <option value="both">Both</option>
                           <option value="AM">AM</option>
                           <option value="PM">PM</option>
                       </select>
                   </div>
               </div>
               
           </div>
               <div class="row">
                  <div class="col-md-3">
                     <div class="input-group input-group-sm mb-3">
                        <div class="input-group-prepend">
                           <span class="input-group-text" id="inputGroup-sizing-sm">Center</span>
                        </div>
                        <input list="centers" class="form-control form-control-sm g_d" name="c_id" id="c_id" required onfocus='this.value=""' onchange='get_route1(this.value)'>
                     </div>
                  </div>    
                  <div class="col-md-3">
                     <div class="input-group input-group-sm mb-3">
                        <div class="input-group-prepend">
                           <span class="input-group-text" id="inputGroup-sizing-sm">Route</span>
                        </div>
                        <input list="r_id_options1" class="form-control form-control-sm g_d" name="r_id" id="r_id" required onfocus='this.value=""' onchange='get_agent(this.value)'>
                     </div>
                  </div>
                  <div class="col-md-3">
                  <div class="input-group input-group-sm mb-3">
                     <div class="input-group-prepend">
                        <span class="input-group-text" id="inputGroup-sizing-sm">Agent</span>
                     </div>
                     <input list="agent_option" class="form-control form-control-sm g_d" name="a_id" id="a_id" required onfocus='this.value=""'>
                  </div>
               </div>
                  <div class="col-md-3  ">
                     <div class="d-grid gap-2">
                        <button class="btn p-1 float-end btn-sm btn-primary g_d" id="get_details" name="get_details" >GET DETAILS</button> 
                     </div>
                  </div>
               </div>
               <datalist id="centers">
                <option id="0" value="PLANT"></option>
               </datalist>
               <datalist id="r_id_options1">
               </datalist> 
   
<datalist id="agent_option">
  
</datalist> 
    
   
  </div>
  <div class="card-body  " id="select-center">
   <div class="text-center bg-faded" id="pre_load1"><progress id="p"  style="width:50%; color: #0dcaf0;" max=100><span>0</span>%</progress>
      <p>Loading... Please Wait....</p></div>
    
  </div>
  <div class="card-body " id="data_result">
    
  <table id="datatable1" class="table table-striped" style="width:100%">
        <thead>
            <tr>
            <th width="15px"><div align="center"><strong>S.No.</strong></div></th>
            <th><div align="center"><strong>txn no.</strong></div></th>
            <th width="15%"><div align="center"><strong>Date</strong></div></th>
            <th><div align="center"><strong>Sess</strong></div></th>
            <th><div align="center"><strong>Agent code</strong></div></th>
            <th><div align="center"><strong>Agent name</strong></div></th>
            <th><div align="center"><strong>Route</strong></div></th>
            <th><div align="center"><strong>Type</strong></div></th>
            <th><div align="center"><strong>Cans</strong></div></th>
            <th><div align="center"><strong>Kgs</strong></div></th>
            <th><div align="center"><strong>Lrs</strong></div></th>
            <th><div align="center"><strong>Fat</strong></div></th>
            <th><div align="center"><strong>SNF</strong></div></th>
            <th><div align="center"><strong>Rate</strong></div></th>
            <th><div align="center"><strong>Amount</strong></div></th>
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
<?php include 'onpageload_script.php';?>

         
                  $('#pre_load').hide();
                   $('#pre_load1').hide();
                  $('#card-pre').show();
                   $('#rec_s_date').focus();
            }


function get_route1(e)
{
    $('#a_r_id').val('');
     $('#a_r_id').attr('disabled','disabled');
     $('#addform').attr('disabled','disabled');
     $('#addbtn').hide();
$('#card-pre').hide();
$('#pre_load').show();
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
                     
     $('#card-pre').show();
$('#pre_load').hide();

                  },
                   error: function() {
                     alert('Something is wrong');
                  }
               });
}




$("#get_details").click(function () {
    var table = $('#datatable1').DataTable();
     table.destroy();
     var c_value = document.getElementById('c_id').value;
     var c_id= $('#centers').find('option[value="' +c_value + '"]').attr('id');
     var r_value = document.getElementById('r_id').value;

     var r_id= $('#r_id_options1').find('option[value="' +r_value + '"]').attr('id');
     var a_value = document.getElementById('a_id').value;

     var a_id= $('#agent_option').find('option[value="' +a_value + '"]').attr('id');
var rec_f_date = document.getElementById('rec_s_date').value;
var rec_e_date = document.getElementById('rec_e_date').value;
var sess = document.getElementById('sess').value;

var receptionquerytype = "get_dairy_report";
$('#card-pre').hide();
$('#pre_load').show();
$.ajax({
               url: 'reception/reception_data.php',
               type: 'POST',
               data: {c_value:c_value,
                    c_id:c_id,
                    r_value:r_value,
                    r_id:r_id,
                    a_value:a_value,
                    a_id:a_id,
                    rec_f_date:rec_f_date,
                    rec_e_date:rec_e_date,
                    sess:sess,
                    receptionquerytype:receptionquerytype},
               success: function(data) {
                  $('#getresult').html(data);
                  datatableresult(); 
                    $('#card-pre').show();
$('#pre_load').hide();
               },
                error: function(error) {
                  alert(eval(error));
               }
            });


});


function get_agent(e){
$('#card-pre').hide();
$('#pre_load').show();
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

                 $('#agent_option').html(data); 
                 $('#card-pre').show();
$('#pre_load').hide();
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
