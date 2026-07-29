<?php 
$page_id = 29;
include("controller_db/controller_db.php");
include 'check_token.php';
$export_title = "Invoice";
$export_column = "1,2,3,4";

$d1 = date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="en">
   <?php include 'header.php'; ?>
    <body>
        <?php include 'nav_bar.php';
         ?>

            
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
   <input type="button" name="linvoice" id="linvoice" value="Invoice" class="btn btn-secondary btn-sm "  onclick="window.location.href='invoice.php'">
 </div>
  </div>
<div class="card-body">
    <div class="form-group row">
      
      <label for="fdate" class="col-2 col-form-label">From Date</label>
      <div class="col-2">
        <input type="date" name="fdate" class="form-control form-control-sm fdate" id="fdate" 
        value="<?php echo $today_date;?>">
      </div>
      
      <label for="tdate" class="col-2 col-form-label">To Date</label>
      <div class="col-2">
        <input type="date" name="tdate" class="form-control form-control-sm tdate" id="tdate" value= "<?php echo $today_date;?>">
      </div>
      
      <div class="col-2">
        <button class="btn btn-primary btn-sm pull-right" id="fresult" >Filter result</button></div>
        
       </div>
      </div>
<div class="card-body">
<table class="table table-borderd table-sm-responsive text-center" width="100%" id="datatable1">
      <thead>
        <th scope="col" width="50px"><input type="checkbox" id="select-all"></th>
        <th scope="col" width="70px">Bill No</th>
        <th scope="col" width="100px">Date</th>
        <th scope="col">Dealer Name</th>
        <th scope="col" width="100px">Amount</th>
        <th scope="col" width="150px">Action</th>
      </thead>
      <tbody id="getresult">
        
      </tbody>
      <tfoot>
        <tr>
          <th></th>
          <th></th>
          <th></th>
          <th>Total</th>
          <th class="inv_total_amt"></th>
          <th></th>
        </tr>
      </tfoot>
      
    </table>

  </div></div>
        </div>
      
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


    $('#pre_load').hide();
    
    $('#card-pre').show();

}


function view(e){
          window.open("print_invoice.php?billid="+e+"&p=0");
 }
function json(e){
          window.open("json_invoice.php?billid="+e+"&p=0");
 }



 function print_a4(e){
          window.open("print_invoice.php?billid="+e+"&p=1");
 }

<?php include 'datatable_script.php';?>


$("#fresult").click(function(){
  var table = $('#datatable1').DataTable();
  table.destroy();

        var fdate = $('.fdate').val();
        var tdate = $('.tdate').val();
        var invoicequerytype = "billlist";
        $.ajax({
               url: 'invoice/invoice_query.php',
               type: 'POST',
               data: {
                fdate:fdate,
                tdate:tdate,
                invoicequerytype:invoicequerytype
                },
                dataType: 'text',
               success: function(data) {
                     $('#getresult').html(data);     
                      datatableresult();
                      totalcalc();

               },
                error: function() {
                  alert('Something is wrong');
               }
            });

    });


function totalcalc(){
  var total = 0.00;
  $('.inv_amt').each(function() {

        total += parseFloat($(this).text());
    });
  $(".inv_total_amt").text(total);
}
</script>