<?php 
$page_id = 27;
$export_title = "DELETE TRANSACTION";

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

    <form name="g_bill" id="g_bill" autocomplete="off">

   <div class="row txn_no">
        <div class="col-md-4 p-2 "><label for="s_center" class="form-label float-end  txn_no mt-2 fw-bold">TXN NO</label></div>
        <div class="col-md-4 p-2 ">
            <input type="number" class="form-control form-control-sm txn_no" name="txn_no" id="txn_no"></div>
       
        <div class="col-md-2 p-2  align-items-start"><button type="button" class="btn  btn-sm btn-primary delete_details" id="delete_details" name="delete_details" >DELETE DETAILS</button>
        </div>
       
        </div>
   
   </form>
  
  </div>
   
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
              $('#pre_load').hide();

    $('#card-pre').show(); 
    
           
            }
$("#delete_details").click(function(){
  if (confirm('Do you want to delete this entry?')) {
    var receptionquerytype = 'dairy_delete'
    
    var txn = document.getElementById('txn_no').value;
    alert(txn);
    $.ajax({
               url: 'reception/reception_query.php',
               type: 'POST',
               data: {
                receptionquerytype:receptionquerytype,                
                txn:txn,
                },
               success: function(data) {
               $('#update').toast('show');
               document.getElementById('txn_no').value = '';
               $('#txn_no').focus();
               },
                error: function() {
                  alert('Something is wrong');
               }
            });
    //alert('Entry Deleted Successfully.');
}
});

            </script>
     
    </body>
</html>
