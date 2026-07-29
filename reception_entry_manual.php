<?php 
$page_id = 26;
include("controller_db/controller_db.php");
include 'check_token.php';
$export_title = "Reception Manual Entry";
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
    <form name="form_reception_m" id="form_reception_m" action="dairy_entry/dairy_entry_manual.php" method="post" autocomplete="off" >
        
 <div class="row mt-4 ">
        
       
        <!-- <div class="col "><label class="col-form-label float-end fw-bold" >S.No :</label></div> -->
        <div class="col"><label class="col-form-label float-end fw-bold" >Date :</label></div>
        <div class="col"><input type="date" name="rec_date_m" id="rec_date_m" class="form-control form-control-sm rec_date_m" value="<?php echo $d1;?>"></div>
        <div class="col"><label class="col-form-label float-end fw-bold" >Session:</label></div>
        <div class="col"><select class="form-control form-control-sm mt-2" id="rec_sess_m" name="rec_sess_m">
            <option <?php if($sess == 'AM'){ echo 'selected=selected';}?> value="AM">AM</option>
            <option <?php if($sess == 'PM'){ echo 'selected=selected';}?> value="PM">PM</option>
        </select></div>
          <div class="col"><label class="col-form-label float-end fw-bold" for="rec_mtype">Milk Type</label></div>
        <div class="col"><select class="form-control form-control-sm mt-2" id="rec_mtype" name="rec_mtype">
            <option value="CM">Cow Milk</option>
            <option value="BM">Buffalo Milk</option>
            <option value="SM">Sour Milk</option>
         
        </select></div>

    </div>

    <div class="row mt-4">
         <div class="col "><label class="col-form-label float-end fw-bold" >Agent Code :</label></div>
        <div class="col"><input type="text" name="rec_acode" id="rec_acode" class="rec_acode form-control mt-2 form-control-sm" required onfocusout="if(this.value=='')this.focus();"></div>
        <div class="col"><label class="col-form-label float-end fw-bold">Agent Name:</label></div>
        <div class="col"><label class="col-form-label fw-bold" id="rec_aname_m">-</label>
        <input type="text" name="rec_aname" id="rec_aname" class="rec_aname form-control mt-2 form-control-sm d-none" required>
        </div>
          <div class="col"><label class="col-form-label float-end fw-bold" >Route:</label></div>
        <div class="col"><label class="col-form-label fw-bold" id="rec_route_m">-</label>
        <input type="text" name="rec_route" id="rec_route" class="rec_route form-control mt-2 form-control-sm d-none" required>
        </div>
      
    </div>
    

    <div class="row m-4">
      <div class="col"><label class="col-form-label float-end fw-bold" >CANS:</label></div>
        <div class="col">
        <input type="text" name="rec_cans" id="rec_cans" class="rec_cans form-control mt-2 form-control-sm" required>
        </div>
         <div class="col-md-2"><label class="col-form-label float-end fw-bold" >Kgs :</label></div>
        <div class="col-md-2"><input type="text" name="rec_kg" id="rec_kg" class="rec_kg form-control mt-2 form-control-sm" required onfocusout="if(this.value=='' || this.value==0)this.focus();" required></div>
        <div class="col-md-2"><label class="col-form-label float-end fw-bold" >Ltrs :</label></div>
        <div class="col-md-2"><input type="text" name="rec_ltr" id="rec_ltr" class="rec_ltr form-control mt-2 form-control-sm" required onfocusout="if(this.value=='' || this.value==0)this.focus();" readonly required></div>
    </div>
     <div class="row m-4">
        <div class="col-md-2"><label class="col-form-label float-end fw-bold" >FAT :</label></div>
        <div class="col-md-2"><input type="text" name="rec_fat" id="rec_fat" class="rec_fat form-control mt-2 form-control-sm" required onfocusout="if(this.value=='' || this.value==0)this.focus();" required></div>
        <div class="col-md-2"><label class="col-form-label float-end fw-bold" >SNF :</label></div>
        <div class="col-md-2"><input type="text" name="rec_snf" id="rec_snf" class="rec_snf form-control mt-2 form-control-sm" required onfocusout="if(this.value=='' || this.value==0)this.focus();" required>

        <input type="text" name="rec_rid" id="rec_rid" class="rec_rid form-control mt-2 form-control-sm d-none" required>
        <input type="text" name="dequerytype" id="dequerytype" class="dequerytype form-control mt-2 form-control-sm d-none" value="de_insert_manual" required>
    </div>
       
    </div>



  
<div class="col-md-12 m-5" align="center">
  
  <button type="submit" class="btn btn-info btn-block col-5 fw-bold text-light">Submit</button>
    

</div>
    </form>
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
var r_id;
            window.onload = function() {
                           <?php include 'onpageload_script.php';?>

    $('#pre_load').hide();
    
    $('#card-pre').show();
    $('#rec_acode').focus();
    
$('#form_reception_m').on('keydown', 'input, select', function(e) {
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



$('#rec_kg').change(function(){
    var kg = this.value;
                var ltr = kg/<?php echo $_SESSION["mp_comp_conv_value"]; ?>;
                ltr = Math.floor(ltr * 10) / 10;
                $('#rec_ltr').val(ltr);
            });

$('#rec_ltr').change(function(){
    var ltr = this.value;
                var kg = ltr*<?php echo $_SESSION["mp_comp_conv_value"]; ?>;
                kg = Math.floor(kg * 100) / 100;
                $('#rec_kg').val(kg);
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
                  $('#rec_aname_m').text(a_data[0]); 
                  $('#rec_aname').val(a_data[0]); 
                  $('#rec_rid').val(a_data[1]); 
                  $('#rec_route_m').text(a_data[2]);  
                  $('#rec_route').val(a_data[2]);  
                }
                
               },
                error: function() {
                  alert('Something is wrong');
               }
            });

});





        </script>
    </body>
</html>
