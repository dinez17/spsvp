<?php 
$page_id = 3;
$export_title = " Download Center Reception Details";
$export_column = "0,1,2,3,4,5";
$datatable_url = "center/center_data.php";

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
    
    <strong class="test"><i class="fa fa-list"></i><?php echo $export_title;?></strong> 
    <hr>
    <div class="row g_d">
               <div class="col-md-3">
                  <div class="input-group input-group-sm mb-3">
                     <div class="input-group-prepend">
                        <span class="input-group-text" id="inputGroup-sizing-sm">Date</span>
                     </div>
                     <input type="date" class="form-control form-control-sm rec_s_date" aria-label="Small" aria-describedby="inputGroup-sizing-sm" id="rec_s_date" name="rec_s_date" value="<?php echo date('Y-m-d');?>" required>
                  </div>
               </div>
               
               <div class="col-md-3">
                   <div class="input-group input-group-sm mb-3">
                       <div class="input-group-prepend">
                           <span class="input-group-text" id="inputGroup-sizing-sm">Session</span>
                       </div>
                       <select class="form-control form-control-sm text-center" id="sess" name="sess" aria_lable="Small"aria-describedby="inputGroup-sizing-sm"  >
                           <option value="1">AM</option>
                           <option value="2">PM</option>
                       </select>
                   </div>
               </div>
               <div class="col-md-3">
                   <div class="input-group input-group-sm mb-3">
                       
                       <button class="btn float-end btn-sm btn-primary input-group-text" onclick="nanosync()">Sync Data</button> 
                   </div>
               </div>
               
           </div>
  </div>
  <div id="data_table"></div>
  <div class="card-body">
  <table id="datatable1" class="table table-striped" style="width:100%">
        <thead>
            <tr>
                <th  scope="col">S.No</th>
                <th  scope="col">Txn. No</th>
                <th  scope="col">Date</th>
                <th class="no-sort" scope="col">Sess</th>
                <th class="no-sort" scope="col">SNo</th>
                <th class="no-sort" scope="col">Code</th>
                <th class="no-sort" scope="col">Name</th>
                <th class="no-sort" scope="col">type</th>
                <th class="no-sort" scope="col">kgs</th>
                <th class="no-sort" scope="col">ltrs</th>
                <th class="no-sort" scope="col">fat</th>
                <th class="no-sort" scope="col">snf</th>
                <th class="no-sort" scope="col">Rate</th>
                <th class="no-sort" scope="col">Amount</th>
                <th class="no-sort" scope="col">Incentive</th>
                <th class="no-sort" scope="col">Center code</th>
                <th class="no-sort" scope="col">Center Name</th>
                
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
       include 'center/center_modal.php';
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
    $('#card-pre').show();
            }

<?php include 'datatable_script.php';?>


function nanosync(){

$('#pre_load').show();
                   
    $('#card-pre').hide();

    var centerquerytype = "get_nano_center_purchase";
    var rec_s_date = $('#rec_s_date').val();
    var sess = $('#sess').val();
  $.ajax({
                  url: 'nano/center-query.php',
                  type: 'POST',
                  data: {
                    centerquerytype:centerquerytype,
                    rec_s_date:rec_s_date,
                    sess:sess,
                    },
                  success: function(data) {
                    var table = $('#datatable1').DataTable();
     table.destroy();
                $('#getresult').html(data); 
datatableresult(); 
$('#pre_load').hide();
    $('#card-pre').show();
    $('#update').toast('show'); 
                  },
                   error: function() {
                     alert('Something is wrong');
                     $('#pre_load').hide();
    $('#card-pre').show();
                  }
               });

}


            </script>
     
    </body>
</html>
