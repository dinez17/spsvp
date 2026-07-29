<?php 
$page_id = 5;
$export_title = "Payment Receipt";
$export_column = "0,1,2";
include("controller_db/controller_db.php");
include 'check_token.php';


$result_vendor = "SELECT * FROM vendor_details WHERE vendor_status = 'ACTIVE' AND vendor_comp_code = ".$_SESSION["mp_usercomp"]." ORDER BY vendor_id ASC";
                            $vendor_result = $mysqli->query($result_vendor); 
                            $row_vendor = mysqli_fetch_assoc($vendor_result);
$total_vendor_rows = mysqli_num_rows($vendor_result);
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
                <div class="card-header row">
    <div class="col-11 text-center">
    <strong class="test"> <?php echo $export_title;?></strong></div>
    <div class="col-1">
   <input type="button" name="linvoice" id="linvoice" value="List Receipt" class="btn btn-secondary btn-sm "  onclick="window.location.href='list-receipt.php'">
 </div>
  </div>
  
  <div class="card-body">
    <form name="add-receipt" id="add-receipt" method="POST" onsubmit="return formval()" action="insert-query-receipt.php" autocomplete="off">
      
      <div class="form-group row">
        <label for="dealername" class="col-sm-12 col-md-2 col-form-label" >Dealer Name</label>
        <div class="col-sm-12 col-md-3">
        <input type="hidden" name="hdid" class="hdid" id="hdid">
        <input type="hidden" value="insert" name="rcptquerytype" class="rcptquerytype" id="rcptquerytype">

        <input list="dlrdetails" name="cpyname" id="cpyname" required class="form-control form-control-sm cpyname" onfocusout='if(this.value=="")
        {
          this.focus();
        }
        ' autocomplete="off">
          <datalist id="dlrdetails">
    <?php 

if($total_vendor_rows>0)
{
  do
  {
    ?>
    <option id="<?php echo $row_vendor['vendor_id']; ?>" op_bal="<?php echo $row_vendor['vendor_op_bal']; ?>" address="<?php echo $row_vendor['vendor_address1'].', '.$row_vendor['vendor_address2'].', '.$row_vendor['vendor_city'];?>" state="<?php echo $row_vendor['vendor_state']; ?>" value="<?php echo strtoupper($row_vendor['vendor_name'].'-'.$row_vendor['vendor_code'])?>" 
        
        >
    <?php 
    }while($row_vendor = mysqli_fetch_assoc($vendor_result));
}   
      ?>  
</datalist>
    
     

      </div>
       

      </div>
       <div class="form-group row">
       
        <label class="col-md-2 col-sm-12 col-form-label">Receipt Amount <i class="fa fa-rupee-sign"></i></label>
        <div class="col-sm-12 col-md-3" >
          <input type="text" name="ramount" class="form-control-sm form-control ramount allow_decimal" id="ramount" value="0.00" required >
        </div>
        <div class="col-md-1"></div>
         <label class=" col-md-2 col-sm-12 col-form-label">Total Balance <i class="fa fa-rupee-sign"></i></label>
        <div class="col-sm-12 col-md-3">
          <input type="text" name="totbal" class="form-control-sm form-control totbal allow_decimal" id="totbal" readonly >
        </div>
        
      </div>
          <div class="form-group row">
            <label class="col-form-label col-md-2" for="rpaytype">Payment type</label>
            <div class="col-md-3">
            <select class="form-control form-control-sm rpaytype" id="rpaytype" name="rpaytype" required>
              <option value="" selected disabled>SELECT</option>
              <option value="CASH">CASH</option>
              <option value="NEFT/RTGS">NEFT/RTGS</option>
              <option value="UPI">UPI</option>
            </select>
          </div>
          <div class="col-md-1"></div>
            <label class="col-md-2 col-form-label">Balance <i class="fa fa-rupee-sign"></i></label>
            <div class="col-sm-12 col-md-3">
              <input type="text" name="c_bal" id="c_bal" class="form-control form-control-sm" readonly></div>
            </div>
            <div class="form-group row">
              <label class="col-md-2 col-form-label" for="rnote">Payment Note</label>
              <div class="col-md-3 col-sm-12">
              <textarea class="form-control form-control-sm rnote"  id="rnote" name="rnote"></textarea>
              </div>
             
        </div>
              <div class= "col text-center">
                <button class="btn btn-success " type="submit" id="dlreceipt">Submit   </button>
              </div>
    
    </form>
  </div>
  
</div>
  </div>
</div>
<br>


         <!-- Footer-->
       <?php 
       include 'agent/agent_modal.php';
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
                   $('#data_result').hide();
    $('#card-pre').show();
          $('#cpyname').focus();
            }

            $('#add-receipt').on('keydown', 'input, select, textarea', function(e) {
      if (e.key === "Enter") {
        var self = $(this), form = self.parents('form:eq(0)'), focusable, next;
        focusable = form.find('input,select,textarea').filter(':visible').not(':input[readonly]');
        next = focusable.eq(focusable.index(this)+1);
        if (next.length) {
          next.select();
            next.focus();
        } 
        
        
        return false;
    }
    
});


            $('#cpyname').on("blur", function (e) {
  
var dlr_name = $(this).val();
var dlr_id = $('#dlrdetails').find('option[value="' +dlr_name + '"]').attr('id');

if(dlr_id>0)
{
document.getElementById('hdid').value = dlr_id;

    var vendorquerytype = 'getop_bal';
  $.ajax({
               url: 'vendor/vendor_query.php',
               type: 'POST',
               data: {dlr_id: dlr_id,
                vendorquerytype:vendorquerytype},
               success: function(data) {
                  document.getElementById('totbal').value=parseFloat(data)+parseFloat($('#dlrdetails').find('option[value="' +dlr_name + '"]').attr('op_bal'));
               
               },
                error: function() {
                  alert('Something is wrong');
               }
            });

  state();
}
else
{
  $('#cpyname').focus();  
}
 });


            $('#ramount').on("keyup", function (e) {
  var opbal = document.getElementById('totbal').value;
  var ramt =  document.getElementById('ramount').value;
  var bal = opbal-ramt;
   document.getElementById('c_bal').value = bal;
});
          </script>
 </body>
</html>
          