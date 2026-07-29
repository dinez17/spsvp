<?php 
$page_id = 26;
include("controller_db/controller_db.php");
include 'check_token.php';
$export_title = "Center Manual Entry";
if(isset($_GET['d1']))
{
$d1 = date('Y-m-d',strtotime($_GET['d1']));
}
else
{
$d1 = date('Y-m-d',strtotime('today'));
}
if(isset($_GET['sess']))
{
$sess = $_GET['sess'];
}
else
{
$sess = 'AM';
}


?>
<!DOCTYPE html>
<html lang="en">
   <?php include 'header.php'; ?>
    <body>
        <?php include 'nav_bar.php';
         ?>

            
        <!-- Page content-->
        <br>
        <div class="container">
        
           
            <div class="card" id="card-pre" style="display: none;">
                
                
                <div class="card-header text-center">
    
    <strong class="test"> <?php echo $export_title;?></strong>
    
  </div>
  
  <div class="card-body">
    

        <form id="import_excel_form" name="import_excel_form" method="post" enctype="multipart/from-data" >
          <div class="row">
            <div class="col input-group">
              <span class="input-group-text" >Select Center</span>
              <input list="centers" name="d_c_id_m" id="d_c_id_m" class="form-control" required >
              <datalist id="centers"></datalist> 
            </div>
            <div class="col input-group">
              
              <input type="file" name="file" id="file" class="form-control" >
            </div>
            <div class="col">
              <button class="btn btn-primary fw-bold text-white btn-sm btn-block" type="submit" name="submit" >Upload</button>
            </div>
            
          </div>
 
 
        </form>
</div>
<div class="table">
  <tbody id="result"></tbody>
</div>
</div>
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
    $('#rec_acode').focus();
     var agentquerytype = "getcenter";
        $.ajax({
               url: 'agent/agent_data.php',
               type: 'POST',
               data: {agentquerytype: agentquerytype},
               success: function(data) {
                  $('#centers').html(data); 
               },
                error: function(error) {
                  alert(eval(error));
               }
            });
};

$('#import_excel_form').on("submit", function(e){
  e.preventDefault();
  var c_value = $('#a_c_id').val();
   var c_id= $('#centers').find('option[value="' +c_value + '"]').attr('id');
   alert(c_id);
  $.ajax({
                    url:'center/center_importdata.php',  
                    method:"POST",  
                    data:new FormData(this),  
                    contentType:false,          // The content type used when sending data to the server.  
                    cache:false,                // To unable request pages to be cached  
                    processData:false, 
                      success: function(data){
                      $("#result").html(data);  
                        alert(data); 
                    }      
         
              
              

     })

});



        </script>
    </body>
</html>
