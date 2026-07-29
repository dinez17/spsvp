<?php 
$page_id = 13;
$export_title = "Proc Analysis I";
$export_column = "0,1,2,3,4,5";
include("controller_db/controller_db.php");
include 'check_token.php';
$d1 = date('Y-m-d',strtotime('today'));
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
                <div class="card-header text-center">
    
    <strong class="test"><i class="fa fa-list"></i><?php echo $export_title;?></strong> 
  </div>
  <div class="card-body">
     <div class="container row">
        
         <div class="col-md-3">
                  <div class="input-group input-group-sm mb-3">
                     <div class="input-group-prepend">
                        <span class="input-group-text" id="inputGroup-sizing-sm">Date</span>
                     </div>
                     <input type="date" class="form-control form-control-sm date" aria-label="Small" aria-describedby="inputGroup-sizing-sm" id="date" name="date" value="<?php echo $d1;?>" required>
                  </div>
               </div>

                <div class="col-md-3">
                   <div class="input-group mb-3">
                        <label class="input-group-text" for="sess">Session</label>
                        <select class="form-select" id="sess">
                          <option selected value="both">Both</option>
                          <option value="AM">AM</option>
                          <option value="PM">PM</option>
                         
                        </select>
                    </div>
               </div>
               <div class="col-md-3">
                     <div class="input-group input-group-sm mb-3">
                        <div class="input-group-prepend">
                           <span class="input-group-text" id="inputGroup-sizing-sm">Center</span>
                        </div>
                      <input list="centers" class="form-control form-control-sm g_d" name="c_id" id="c_id" required onfocus='this.value=""' autocomplete="OFF">
                          <datalist id="centers"></datalist>
                     </div>
                  </div>
               <div class="col-md-3">
                   <button class="btn btn-primary proc_btn" name="proc_btn" id="proc_btn">Get Data</button>
                  
               </div>
     </div>
  
  <table id="datatable1" class="table table-striped " style="width:100%">
   
        <thead>
            <tr>
                <th class="float-end" >Date :</th>
               <td id="r_date"></td>
                <th class="float-end" >Session : </th>
               <td id="r_sess"></td>
                <th class="float-end">Center :  </th>
               <td id="r_cent"></td>
            </tr>
            <tr>
                <th>S.no</th>
                <th>Route Name</th>
                <th>Qty(Lr)</th>
                <th>Amount</th>
                <th>Avg FAT</th>
                <th>Avg SNF</th>
            </tr>
        </thead>
        <tbody id="getresult">
            
        </tbody>
        
    </table>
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

           var agentquerytype = "getcenter";
        $.ajax({
               url: 'agent/agent_data.php',
               type: 'POST',
               data: {agentquerytype: agentquerytype},
               success: function(data) {               
                  $('#centers').html(data); 
                    $('#pre_load').hide();
    $('#card-pre').show();
     $('#date').focus();             
               },
                error: function(error) {
                  alert(eval(error));
               }
            });

}

$('#proc_btn').click(function(){
    var table = $('#datatable1').DataTable();
     table.destroy();
    procquerytype='proc_1';
    var date = document.getElementById('date').value;
    var datearray = date.split("-");
    date1 = datearray[2]+'-'+datearray[1]+'-'+datearray[0];
    var sess= document.getElementById('sess').value;
    var c_value = document.getElementById('c_id').value;
    var c_id= $('#centers').find('option[value="' +c_value + '"]').attr('id');
    var message = "Date : "+date1+"  Session : "+sess+"    Center Name : "+ c_value;
$('#card-pre').hide();
$('#pre_load').show();
$('#r_date').text(date1);
$('#r_sess').text(sess);
$('#r_cent').text(c_value);
   $.ajax({
               url: 'proc/proc_data.php',
               type: 'POST',
               data: {procquerytype: procquerytype,
                date: date,
                sess:sess,
                c_id:c_id,
               },
               success: function(data) {
                $('#getresult').html(data);
                datatableresult(message);
                $('#pre_load').hide();
                 $('#card-pre').show();
                 $('#t_head').show();
               },
                error: function(error) {
                  alert(eval(error));
               }
            });


});

<?php include 'datatable_script.php';?>


        </script>
    </body>
</html>
