<?php 
$page_id = 24;
include("controller_db/controller_db.php");
include 'check_token.php';
$export_title = "LAB Entry";
$d1 = date('Y-m-d',strtotime('today'));
$sess = $_SESSION["mp_session"];
$result_de_count = "SELECT d_sno FROM center_dairy_reception WHERE d_date='$d1' AND d_session = '$sess' AND d_fat = '0.00' AND d_SNF = '0.00' AND d_center_id = 0 AND d_a_comp_id = ".$_SESSION["mp_usercomp"]." ORDER BY d_sno ASC";
                            $de_count_result = $mysqli->query($result_de_count); 
                            $row_sno = mysqli_fetch_assoc($de_count_result);
                $total_de_count = mysqli_num_rows($de_count_result);
?>
<!DOCTYPE html>
<html lang="en">
   <?php include 'header.php'; ?>
    <body>
        <?php include 'nav_bar.php';
         ?>

            
        <!-- Page content-->
        <br>
        <div class="container ">
        
            <div class="text-center"  id="pre_load" >
  <div class="spinner-border" role="status">
    
  </div>
  <p>Loading... Please Wait....</p>
</div>
            <div class="card" id="card-pre" style="display: none;">
                
                
                <div class="card-header text-center">
    
    <strong class="test"> <?php echo $export_title;?></strong>
 
  </div>
  
  <div class="card-body">
    <form name="form_lab" id="form_lab" enctype="multipart/form-data " autocomplete="off" >
        
    <?php
  if($total_de_count>0)
  {
    ?>
    
    
 <div class="row mt-4 ms-4 text-center ">
        <div class="col-2"><label class="col-form-label  fw-bold" >Date  :<span id="l_date"><?php echo date('d-m-Y',strtotime('today'));?></span></label></div>
        <div class="col-2"><label class="col-form-label  fw-bold" >Sess  :<span id="l_sess"><?php echo $sess;?></span></label></div>
        
        <div class="col "><label class="col-form-label  fw-bold" >S.No  :<span id="l_sno"><?php echo $row_sno['d_sno'];?></span></label></div>
        <div class="col "><label class="col-form-label  fw-bold" >Pending Samples  :<span id="l_pending"><?php echo $total_de_count;?></span></label></div>
     
    </div>

    <div class="row  ms-4 mt-4 text-center" >
        <div class="col-2"><label class="col-form-label float-end fw-bold">Select Analyzer :</label></div>
        <div class="col-2">
            <select class="form-control form-control-sm fw-bold" id="l_anlyzer" name="l_anlyzer">
                <option value="1">Eco milk-1</option>
             <!--   <option value="2">Eco milk-2</option> -->
            </select>
        </div>
        <div class="col "><label class="col-form-label  fw-bold" >Fat  :<span id="l_fat" class="ms-2">-</span></label></div>
        <div class="col "><label class="col-form-label  fw-bold" >Snf  :<span id="l_snf" class="ms-2">-</span></label></div>
        
    </div>
<div class="row col text-center"><label class="col-form-label  fw-bold" >Result  :<span id="l_result" class="ms-2">-</span></label></div>
<div class="row m-5">

  <button type="button" class="btn btn-success col-5 get_fs fw-bold text-light" >Get Data</button>
  <div class="col"></div>
  <button type="submit" class="btn btn-info col-5  fw-bold text-light">Submit</button>
    

</div>
 <?php 
  }
  else
  {
    ?>
   <div class=" text-center fw-bold">No Pending Samples  </div> 
    <?php 
  }
  ?>
    </form>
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
        
    </body>
    <!-- Bootstrap core JS-->
        <script src="js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
        <script src="js/jquery-3.5.1.js"></script>
        <script src="js/jquery.dataTables.min.js"></script>
        <script src="js/dataTables.bootstrap5.min.js"></script>

<script src="js/dataTables.buttons.min.js"></script>
<script src="js/jszip.min.js"></script>
<script src="js/pdfmake.min.js"></script>
<script src="js/vfs_fonts.js"></script>
<script src="js/buttons.html5.min.js"></script>
<script src="js/buttons.print.min.js"></script>
<script src="js/custom.js"></script>

        <script type="text/javascript">

            window.onload = function() {
                           <?php include 'onpageload_script.php';?>
               
    $('#pre_load').hide();
    
    $('#card-pre').show();
    $('#rec_acode').focus();
   
}

$('.get_fs').click(function(){
    var dequerytype = "get_fat_snf";
    var analyzer_no = document.getElementById('l_anlyzer').value;
   
$.ajax({
               url: 'dairy_entry/dairy_entry_data.php',
               type: 'POST',
               data: {
                dequerytype:dequerytype,
                analyzer_no:analyzer_no
                
                },
               success: function(data) {
            var r_data = data.split('-');
                $('#l_fat').text(r_data[0]);
                $('#l_snf').text(r_data[1]);
                $('#l_result').text(r_data[2]);
               },
                error: function() {
                  alert('Something is wrong');
               }
            });
});

$("#form_lab").submit(function(form) {
    event.preventDefault();
   form_submit();
});

function form_submit()
{
     var dequerytype = "fs_update";
      var l_date = $('#l_date').text();
      var l_sess = $('#l_sess').text();
var l_sno = $('#l_sno').text();
var l_fat = $('#l_fat').text();
var l_snf = $('#l_snf').text();
  if(l_fat!=="-" && l_snf !=="-")
  {
  $.ajax({
               url: 'dairy_entry/dairy_entry_query.php',
               type: 'POST',
               data: {
                dequerytype:dequerytype,
                l_date:l_date,
                l_sess:l_sess,
                l_sno:l_sno,
                l_fat:l_fat,
                l_snf:l_snf,
                },
               success: function(data) {
                sessionStorage.setItem("reloading", "update");
                document.location.reload(); 
               },
                error: function() {
                  alert('Something is wrong');
               }
            });
}

   }

        </script>

        
</html>
