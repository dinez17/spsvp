<?php 
$page_id = 23;
include("controller_db/controller_db.php");
include 'check_token.php';
$export_title = "Reception Entry";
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
        <div class="container">
        
           
            <div class="card" id="card-pre" style="display: none;">
                
                
       <div class="card-header text-center">
    
    <strong class="test"> <?php echo $export_title;?></strong>
    <?php 
                if(date('H')>12 && date('H')<14)
                {
                    ?>
                    <button class="btn float-end btn-sm btn-info text-light p-2" data-bs-toggle="modal" id="sessModal" data-bs-target="#exampleModal" ><?php echo $_SESSION["mp_session"];?></button> 
                    <?php 
}
?>
  </div>
  <div class="card-body">
    <form name="form_reception" id="form_reception" action="add_dairy.php" method="post">
     
 <div class="row col">
        
        <div class="col"><label class="col-form-label float-end fw-bold" >Date :</label></div>
        <div class="col"><label class="col-form-label fw-bold" id="rec_date"><?php echo date('d-m-Y',strtotime('today'));?></label>
            <input type="hidden" name="date" id="date" value="<?php echo date('d-m-Y',strtotime('today'));?>"></div>
        <div class="col"><label class="col-form-label float-end fw-bold" >Session:</label></div>
        <div class="col"><label class="col-form-label  fw-bold" id="rec_sess" ><?php echo $_SESSION["mp_session"];?></label>
            <input type="hidden" name="sess" id="sess" value="<?php echo $_SESSION["mp_session"];?>"></div>
        
    </div>


  <div class="row m-5 pb-3 ">
         <div class="col"><label class="col-form-label float-end fw-bold" for="rec_mtype">Milk Type</label></div>
        <div class="col"><select class="form-control form-control-sm mt-2" name="rec_mtype" id="rec_mtype">
            <option value="CM">Cow Milk</option>
            <option value="BM">Buffalo Milk</option>
            <option value="SM">Sour Milk</option>
         
        </select></div>
        <div class="col "><label class="col-form-label float-end fw-bold" >Agent Code :</label></div>
        <div class="col"><input type="text" name="rec_acode" id="rec_acode" class="rec_acode form-control mt-2 form-control-sm" required></div>
       
       

          
    </div>
<div class="row m-5">
  
  <button type="submit" class="btn btn-info btn-block fw-bold text-light">Submit</button>
    

</div>
    </form>
</div>
</div>
        </div>
      <?php 
      // include 'addroutemodal.php';
      include 'changepasswordmodal.php';
      include 'sessionmodel.php';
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
var r_id;
            window.onload = function() {
                           <?php include 'onpageload_script.php';?>

                           <?php
                           if(isset($_GET['id']) && $_GET['id']==1)
{
    echo 'invalid_agent();';
}
                           ?>

    $('#pre_load').hide();
    
    $('#card-pre').show();
    $('#rec_acode').focus();
    


}

function invalid_agent()
{
    $('#invalid_agent').toast('show');
               $('#rec_acode').val('');
               $('#rec_acode').focus();
}
function sess(e){
    var sess = e;

    $.ajax({
               url: 'session_update.php',
               type: 'POST',
               data: {
                sess:sess,
                },
               success: function(data) {
               $('#sessModal').text(data);
               $('#rec_sess').text(data);
               $('#sess').val(data);
               
               
               },
                error: function() {
                  alert('Something is wrong');
               }
            });
    

}
        </script>
    </body>
</html>
