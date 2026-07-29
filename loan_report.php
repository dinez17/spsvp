<?php 
$page_id = 16;
$export_title = "Loan Ledger Details";
$export_column = "0,1,2,3,4";
$datatable_url = "reception/reception_data.php";
$d1 = date('Y-m-d',strtotime('today'));
$d2 = date('Y-m-d',strtotime('today'));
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
              <div class="text-center"  id="spinner" >
  <div class="spinner-border" role="status">
    
  </div>
  <p>Loading... Please Wait....</p>
</div>
            <div class="card" id="card-pre" style="display: none;">
                <div class="card-header text-center">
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
                           <span class="input-group-text" id="inputGroup-sizing-sm">Center</span>
                        </div>
                        <input list="centers" class="form-control form-control-sm g_d" name="c_id" id="c_id" required onfocus='this.value=""' onchange='get_agent(this.value)'>
                     </div>
                  </div>
                   <div class="col-md-3">
                  <div class="input-group input-group-sm mb-3">
                     <div class="input-group-prepend">
                        <span class="input-group-text" id="inputGroup-sizing-sm">Agent</span>
                     </div>
                     <input list="agent_option" class="form-control form-control-sm g_d" name="a_id" id="a_id" required onfocus='this.value=""'>
                     <button class="btn p-1 float-end btn-sm btn-primary g_d" id="get_details" name="get_details" >GET DETAILS</button> 
                  </div>
               </div> 
                
             
               
           </div>
               
               <datalist id="centers">
               </datalist>
             
   
<datalist id="agent_option">
  
</datalist> 
    
   
  </div>
  <div class="card-body  " id="select-center">
 
    
  </div>
  <div class="card-body " id="data_result">
    <div class="text-center"><h5 id="l_s_aname"></h5></div>
    
  <table id="datatable1" class="table table-striped table-sm" style="width:100%">
        <thead>
            <tr>
            <th width="15%"><div align="center"><strong>Date</strong></div></th>
            <th><div align="center"><strong>Particulars</strong></div></th>
            <th><div align="center"><strong>Credit</strong></div></th>
            <th><div align="center"><strong>Debit</strong></div></th>
            <th><div align="center"><strong>Balance</strong></div></th>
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


          var agentquerytype = "getcenter";
        $.ajax({
               url: 'agent/agent_data.php',
               type: 'POST',
               data: {agentquerytype: agentquerytype},
               success: function(data) {
               
                  $('#centers').html(data);
                  $('#spinner').hide();
                   $('#card-pre').show();
                   $('#rec_s_date').focus();
               },
                error: function(error) {
                  alert(eval(error));
               }
            });
            }


<?php include 'datatable_script.php';?>



$("#get_details").click(function () {
    var table = $('#datatable1').DataTable();
     table.destroy();
     var c_value = document.getElementById('c_id').value;
     var c_id= $('#centers').find('option[value="' +c_value + '"]').attr('id');
     
     var a_value = document.getElementById('a_id').value;

     var a_id= $('#agent_option').find('option[value="' +a_value + '"]').attr('id');
var rec_f_date = document.getElementById('rec_s_date').value;
var rec_e_date = document.getElementById('rec_e_date').value;
var message = "center : "+c_value+ " agent :"+a_value+" ("+rec_f_date+"-"+rec_e_date+")";
var receptionquerytype = "loan_ledger";
$('#card-pre').hide();
$('#spinner').show();
$.ajax({
               url: 'reception/reception_data.php',
               type: 'POST',
               data: {c_value:c_value,
                    c_id:c_id,
                    a_value:a_value,
                    a_id:a_id,
                    rec_f_date:rec_f_date,
                    rec_e_date:rec_e_date,
                    receptionquerytype:receptionquerytype},
               success: function(data) {
                  $('#getresult').html(data);

                  datatableresult(message); 
                  $('#l_s_aname').text(a_value);
                    $('#card-pre').show();
$('#spinner').hide();
               },
                error: function(error) {
                  alert(eval(error));
               }
            });


});


function get_agent(e){
$('#card-pre').hide();
$('#spinner').show();
            var receptionquerytype= "get_agent";
              var c_value = e;
              var rec_c_id= $('#centers').find('option[value="' +c_value + '"]').attr('id');
              var rec_r_id = 0;
              var hide_all =1;
            $.ajax({
               url: 'reception/reception_data.php',
               type: 'POST',
               data: {receptionquerytype: receptionquerytype,
                 rec_c_id:rec_c_id,
                 rec_r_id:rec_r_id,
                 hide_all:hide_all
               },
               success: function(data) {

                 $('#agent_option').html(data); 
                 $('#spinner').hide();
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
