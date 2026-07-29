<?php 
$page_id = 23;
$export_title = "Reception Entry";
include("controller_db/controller_db.php");
include 'check_token.php';
$d1 = date('Y-m-d',strtotime('today'));

$result_de_count = "SELECT d_id FROM center_dairy_reception WHERE d_date='$d1' AND d_center_id = 0 AND d_a_comp_id = ".$_SESSION["mp_usercomp"];
                            $de_count_result = $mysqli->query($result_de_count); 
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
    <form name="form_reception" id="form_reception" enctype="multipart/form-data " autocomplete="off" >
        
    
    
    
 <div class="row mt-4 ">
        
        <div class="col "><label class="col-form-label float-end fw-bold" >S.No :</label></div>
        <div class="col"><label class="col-form-label fw-bold" id="rec_sno"><?php echo ++$total_de_count;?></label></div>
        <div class="col"><label class="col-form-label float-end fw-bold" >Date :</label></div>
        <div class="col"><label class="col-form-label fw-bold" id="rec_date"><?php echo date('d-m-Y',strtotime('today'));?></label></div>
        <div class="col"><label class="col-form-label float-end fw-bold" >Session:</label></div>
        <div class="col"><label class="col-form-label  fw-bold" id="rec_sess" ><?php echo $_SESSION["mp_session"];?></label></div>
        
    </div>

    <div class="row mt-4">
        <div class="col"><label class="col-form-label float-end fw-bold">Agent Name:</label></div>
        <div class="col"><label class="col-form-label fw-bold" id="rec_aname">-</label></div>
         <div class="col"><label class="col-form-label float-end fw-bold" >Milk in kgs & Ltrs:</label></div>
        <div class="col"><label class="col-form-label fw-bold" ><span id="rec_kg">00</span><sub>Kg</sub> :<span id="rec_ltr">00</span> <sub>ltr</sub></label></div>    <div class="col"><label class="col-form-label float-end fw-bold" >Route:</label></div>
        <div class="col"><label class="col-form-label fw-bold" id="rec_route">-</label></div>
    </div>



  <div class="row mt-4 pb-3 ">
         <div class="col"><label class="col-form-label float-end fw-bold" for="rec_mtype">Milk Type</label></div>
        <div class="col"><select class="form-control form-control-sm mt-2" id="rec_mtype">
            <option value="CM">Cow Milk</option>
            <option value="BM">Buffalo Milk</option>
            <option value="SM">Sour Milk</option>
         
        </select></div>
        <div class="col "><label class="col-form-label float-end fw-bold" >Agent Code :</label></div>
        <div class="col"><input type="text" name="rec_acode" id="rec_acode" class="rec_acode form-control mt-2 form-control-sm" required onfocusout="if(this.value=='')this.focus();"></div>
         <div class="col"><label class="col-form-label float-end fw-bold" >No.of cans:</label></div>
           <div class="col me-3  "><input type="text" name="rec_cans" id="rec_cans" class="rec_cans form-control form-control-sm mt-2 allow-decimal" required></div>
       

          
    </div>
<div class="row m-5">
  
  <button type="button" onclick="get_kg()" class="btn btn-success btn-block col-5 mx-3 p-3 fw-bold text-light">GET KG</button>
  <button type="submit" class="btn btn-info btn-block col-5 fw-bold text-light">Submit</button>
    

</div>
    </form>
</div>
</div>
        </div>
      <?php 
      include 'addroutemodal.php';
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

    $('#pre_load').hide();
    
    $('#card-pre').show();
    $('#rec_acode').focus();
    
$('#form_reception').on('keydown', 'input, select', function(e) {
      if (e.key === "Enter") {
        var self = $(this), form = self.parents('form:eq(0)'), focusable, next;
        focusable = form.find('input').filter(':visible').not(':input[readonly]');
        next = focusable.eq(focusable.index(this)+1);
        if (next.length) {
          next.select();
            next.focus();
        } 
        else
        {
            form_submit();
        }
        
        return false;
    }
    
});


}

$("#form_reception").submit(function(form) {
    event.preventDefault();
   form_submit();
});

function get_kg(){
    $('.get_kg').hide();
var dequerytype = "get_kg";
$.ajax({
               url: 'dairy_entry/dairy_entry_data.php',
               type: 'POST',
               data: {
                dequerytype:dequerytype,
                },
               success: function(data) {
                $('#rec_kg').text(data);
                var ltr = data/<?php echo $_SESSION["mp_comp_conv_value"]; ?>;
                ltr = Math.floor(ltr * 10) / 10;
                $('#rec_ltr').text(ltr);
    $('.get_kg').show();

               },
                error: function() {
                  alert('Something is wrong');
               }
            });
  
}

function form_submit()
{
     var dequerytype = "de_insert";
   var r_sno = $('#rec_sno').text();
   var rec_date = $('#rec_date').text();
   var rec_sess = $('#rec_sess').text();
var rec_aname = $('#rec_aname').text();
var rec_route = $('#rec_route').text();
var rec_kg = $('#rec_kg').text();
var rec_ltr = $('#rec_ltr').text();
var rec_mtype = $('#rec_mtype').val();
var rec_acode = $('#rec_acode').val();
var rec_cans = $('#rec_cans').val();
var rec_rid = r_id;

  $.ajax({
               url: 'dairy_entry/dairy_entry_query.php',
               type: 'POST',
               data: {
                dequerytype:dequerytype,
r_sno:r_sno,
rec_date:rec_date,
rec_sess:rec_sess,
rec_aname:rec_aname,
rec_route:rec_route,
rec_kg:rec_kg,
rec_ltr:rec_ltr,
rec_mtype:rec_mtype,
rec_acode:rec_acode,
rec_cans:rec_cans,
rec_rid:rec_rid,
                },
               success: function(data) {
                sessionStorage.setItem("reloading", "insert");
                document.location.reload(); 
               },
                error: function() {
                  alert('Something is wrong');
               }
            });
   }

   $('#rec_cans').onfocusout(function(){
    get_kg();
   });

$('#rec_acode').change(function(){
var a_code = this.value;
var dequerytype = "get_agent";
$.ajax({
               url: 'dairy_entry/dairy_entry_data.php',
               type: 'POST',
               data: {
                dequerytype:dequerytype,
                a_code:a_code
                },
               success: function(data) {
                if(data=="-")
                {
               $('#invalid_agent').toast('show');
               $('#rec_acode').val('');
               $('#rec_acode').focus();
                }
                else
                {
                    var a_data = data.split('-');
                  $('#rec_aname').text(a_data[0]); 
                  r_id = a_data[1]; 
                  $('#rec_route').text(a_data[2]);  
                }
                
               },
                error: function() {
                  alert('Something is wrong');
               }
            });

});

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
               
               
               },
                error: function() {
                  alert('Something is wrong');
               }
            });
    

}
        </script>
    </body>
</html>
