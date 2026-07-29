<?php 
$page_id = 6;
$export_title = "Bank Details";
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
                     <div class="d-flex justify-content-start">
                        <div class="col-md-2 "><strong class="test"><i class="fa fa-list"></i> Bank List</strong> </div>
      <label class="form-label  ">    Bank Name  :</label>
      <div class="m-1"></div>
      <div class="col-5">
      <input type="text" name="bankname" id="bankname" class="form-control form-control-sm bankname">
      <input type="hidden" name="bankid" id="bankid" class="form-control form-control-sm bankid">
      </div>
      <div class="col-1"> <button class="btn float-end  btn-sm btn-primary" id="addbank"  > Add </button> </div>
      
      </div>
    
   
  </div>
  <div class="card-body">
  
  <table id="datatable1" class="table table-striped " style="width:100%">
        <thead>
            <tr style="text-align: center;">
                <th>S.NO</th>
                <th>Bank Name</th>
                <th >Action</th>
        </thead>
        <tbody id="bank_table" style="text-align: center;">
            
        </tbody>
        
    </table>
  </div>
</div>
        </div>
      <?php 
      include 'addroutemodal.php';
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
           
            $('#pre_load').hide();
                $('#card-pre').show();
                get_bank_data();
  
}
 function bank_delete(e){
           var d_b_id = e;
            var bankquerytype = "delete";
           if(confirm('Are you sure to remove this record ?'))
           {
            $.ajax({
                  url: 'bankdata.php',
                  type: 'POST',
                  data: {d_b_id:d_b_id,
bankquerytype:bankquerytype },
                  success: function(data) {
                     
               document.location.reload();

                  },
                   error: function() {
                     alert('Something is wrong');
                  }
               });
    
           }
       }





function get_bank_data()
{
                $('#card-pre').hide();
     $('#pre_load').show();
    var bankquerytype='getdata';
                $.ajax({
               url: 'bankdata.php',
               type: 'POST',
               data : {
                bankquerytype:bankquerytype
               },
               success: function(data) {
                $('#bank_table').html(data); 
                 $('#pre_load').hide();
                $('#card-pre').show();
               },
                error: function(error) {
                  alert(eval(error));
               }
            });
}
$('#addbank').click(function(){
var bank = document.getElementById('bankname').value;
var bankquerytype='insert';
 $.ajax({
               url: 'bankdata.php',
               type: 'POST',
               data: {bankquerytype: bankquerytype,
                bank:bank},
               success: function(data) {
                document.getElementById('bankname').value="";
                get_bank_data();

               
               },
                error: function(error) {
                  alert(eval(error));
               }
            });
});
        </script>
    </body>
</html>
