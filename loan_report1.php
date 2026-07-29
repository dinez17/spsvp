<?php 
$page_id = 16;
$export_title = " Agentwise Loan Ledger Details";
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
                <div class="card-header">
                    <strong class="test"><i class="fa fa-list"></i><?php echo $export_title;?></strong>
                
  </div>
  <div class="card-body  " id="select-center">
 
    
  </div>
  <div class="card-body " id="data_result">
    <div class="text-center"><h5 id="l_s_aname"></h5></div>
    
  <table id="datatable1" class="table table-striped table-sm" style="width:100%">
        <thead>
            <tr>
            <th width="15%"><div align="center"><strong>S.No</strong></div></th>
            <th><div align="center"><strong>Agent Code</strong></div></th>
            <th><div align="center"><strong>Agent Name</strong></div></th>
            <th><div align="center"><strong>Loan Given</strong></div></th>
            <th><div align="center"><strong>Loan Received</strong></div></th>
            <th><div align="center"><strong>Balance</strong></div></th>
            <th><div align="center"><strong>EMI</strong></div></th>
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
 getdetails();
            }


<?php include 'datatable_script.php';?>


function getdetails() {
    var table = $('#datatable1').DataTable();
     table.destroy();
     var message = '';
var receptionquerytype = "loan_ledger1";
$('#card-pre').hide();
$('#spinner').show();
$.ajax({
               url: 'reception/reception_data.php',
               type: 'POST',
               data: {                    
               
                    receptionquerytype:receptionquerytype},
               success: function(data) {
                  $('#getresult').html(data);

                  datatableresult(message); 
//                   $('#l_s_aname').text(a_value);
//                     $('#card-pre').show();
$('#spinner').hide();
               },
                error: function(error) {
                  alert(eval(error));
               }
            });


}




            </script>
     
    </body>
</html>
