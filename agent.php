<?php 
$page_id = 5;
$export_title = "Farmers Details";
$export_column = "0,1,2";
$datatable_url = "agent/agent_data.php";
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
                    
                     <button class="btn float-end btn-sm btn-primary mx-2" data-bs-toggle="modal" data-bs-target="#addagentmodal" onclick='document.getElementById("a_c_id").autofocus = true;'>Add Farmers</button>
                    <hr>
                      <div class="row g_d">
       <div class="col-md-2"></div>
        
             <div class="col-md-2 "><label for="r_id" class="form-label float-end  g_d mt-2 fw-bold">Select Route</label></div>
             <div class="col-md-2 p-2 ">
            <input list="r_id_options" class="form-control form-control-sm" name="r_id" id="r_id" required onfocus='this.value=""'></div>
        <div class="col-md-2 p-2  align-items-start"><button class="btn  btn-sm btn-primary g_d" id="get_details" name="get_details" >GET DETAILS</button>
        </div>
        
    </div> 
   <datalist id="centers">
    <option id="0" value="P001-PLANT">
     
  
</datalist> 
<datalist id="r_id_options">
  
</datalist> 
    
   
  </div>
  <div class="card-body  " id="select-center">
    <div class="text-center"  id="pre_load1" >
  <div class="spinner-border" role="status">
    
  </div>
  <p>Loading... Please Wait....</p>
</div>
    
  </div>
  <div class="card-body " id="data_result">
    
  <table id="datatable1" class="table table-striped" style="width:100%">
        <thead>
            <tr>
                <th  scope="col">Farmer Code</th>
                <th scope="col">Farmer Name</th>
                <th scope="col">BANK Name</th>
                <th scope="col">IFSC Code</th>
                <th scope="col">Account Number</th>
                <th scope="col">Spl. Inc (CM)</th>
                <th scope="col">Spl. Inc (BM)</th>
                
                <th scope="col" class="text-center">Action</th>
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
          get_route('P001-PLANT');

            }




$("#get_details").click(function () {
    var table = $('#datatable1').DataTable();
     table.destroy();
      var g_center='P001-PLANT';
      var g_c_id= 0;
      var g_route=document.getElementById('r_id').value;
      var g_r_id= $('#r_id_options').find('option[value="' +g_route + '"]').attr('id');
 
   $(".g_d").hide();
    $('#data_result').hide();
    $('#pre_load1').show();
var agentquerytype = "getagent";

$.ajax({
               url: 'agent/agent_data.php',
               type: 'POST',
               data: {agentquerytype: agentquerytype,
                g_c_id: g_c_id,
                g_r_id:g_r_id},
               success: function(data) {
                  $('#getresult').html(data); 
                      $('#pre_load1').hide();
                  $('.g_d').show(); 
                  $('#data_result').show();   
                  datatableresult('Agent');

               },
                error: function(error) {
                  alert(eval(error));
               }
            });


});

<?php include 'datatable_script.php';?>

function get_agent_code(e)
{
  if(e==9999)
  {
alert("Agent Code Already Exist");
                    $('#a_code').val('');
                    $('#a_code').focus();
  }
  else
  {
    var agent_code = e;
    var c_value = $('#a_c_id').val();
    var c_id= $('#centers').find('option[value="' +c_value + '"]').attr('id');
    var agentquerytype = "getagentcode";
$.ajax({
               url: 'agent/agent_data.php',
               type: 'POST',
               data: {agentquerytype: agentquerytype,
                agent_code: agent_code,
                c_id:c_id
               },
               success: function(data) {
                if(data==1)
                {
                    alert("Agent Code Already Exist");
                    $('#a_code').val('');
                    $('#a_code').focus();
                }
               },
                error: function(error) {
                  alert(eval(error));
               }
            });
  }
    

}

$("#add_agent").submit(function(form) {

        var agentquerytype = "insert";
        var a_code = document.getElementById('a_code').value;
        var a_name = document.getElementById('a_name').value;
        var a_address = document.getElementById('a_address').value;
        var a_city = document.getElementById('a_city').value;
        var a_pincode = document.getElementById('a_pincode').value;
        var a_email = document.getElementById('a_email').value;
        var a_mobile = document.getElementById('a_mobile').value;
        var a_c_value = document.getElementById('a_c_id').value;
        var a_c_id= $('#centers').find('option[value="' +a_c_value + '"]').attr('id');
        var a_r_value = document.getElementById('a_r_id').value;
        var a_r_id= $('#r_id_options1').find('option[value="' +a_r_value + '"]').attr('id');
        var a_mop = document.getElementById('a_mop').value;
        var a_ac_name = document.getElementById('a_ac_name').value;
        var a_ac_no = document.getElementById('a_ac_no').value;
        var a_bank_name = document.getElementById('a_bank_name').value;
        var a_branch = document.getElementById('a_branch').value;
        var a_ifsc_code = document.getElementById('a_ifsc_code').value;
        
        if($('#a_sms_alert').prop('checked') === true)
        {
            document.getElementById('a_sms_alert').value = 1;
            
        }
        else
        {
            document.getElementById('a_sms_alert').value = 0;
        }

        if($('#a_email_alert').prop('checked') === true)
        {
            document.getElementById('a_email_alert').value = 1;

        }
        else
        {
            document.getElementById('a_email_alert').value = 0;

        }

             var a_sms_alert = document.getElementById('a_sms_alert').value;
            var a_email_alert = document.getElementById('a_email_alert').value;
        
//         alert(agentquerytype);
// alert(a_code);
// alert(a_name);
// alert(a_address);
// alert(a_city);
// alert(a_pincode);
// alert(a_email);
// alert(a_mobile);
// alert(a_c_value);
// alert(a_c_id);
// alert(a_r_value);
// alert(a_r_id);
// alert(a_mop);
// alert(a_ac_name);
// alert(a_ac_no);
// alert(a_bank_name);
// alert(a_branch);
// alert(a_ifsc_code);
// alert(a_sms_alert);
// alert(a_email_alert);

         $.ajax({
               url: 'agent/agent_query.php',
               type: 'POST',
               data: {agentquerytype: agentquerytype,
                    a_code:a_code,
                    a_name:a_name,
                    a_address:a_address,
                    a_city:a_city,
                    a_pincode:a_pincode,
                    a_email:a_email,
                    a_mobile:a_mobile,
                    a_c_value:a_c_value,
                    a_c_id:a_c_id,
                    a_r_value:a_r_value,
                    a_r_id:a_r_id,
                    a_mop:a_mop,
                    a_ac_name:a_ac_name,
                    a_ac_no:a_ac_no,
                    a_bank_name:a_bank_name,
                    a_branch:a_branch,
                    a_ifsc_code:a_ifsc_code,
                    a_sms_alert:a_sms_alert,
                    a_email_alert:a_email_alert
                },
               success: function(data) {
                if(data=1)
                {
                    sessionStorage.setItem("reloading", "insert");
                }
                else
                {
                    sessionStorage.setItem("reloading", "insertfailed");
                }
                
                    document.location.reload();    
               },
                error: function() {
                  alert('Something is wrong');
               }
            });
       });
$("#bulkAddagent").submit(function(form){
  event.preventDefault();
         var agentquerytype = "add_bulk_agent";
         var b_a_c_value = document.getElementById('b_a_c_id').value;
        var b_a_c_id= $('#centers').find('option[value="' +b_a_c_value + '"]').attr('id');
       // alert(b_a_c_id);
        var b_a_r_value = document.getElementById('b_a_r_id').value;
        var b_a_r_id= $('#r_id_options1').find('option[value="' +b_a_r_value + '"]').attr('id');
       // alert(b_a_r_id);
        var a_count = document.getElementById('a_count').value;
       // alert(a_count);
        $.ajax({
               url: 'agent/agent_query.php',
               type: 'POST',
               data: {agentquerytype: agentquerytype,
                b_a_c_id:b_a_c_id,
                b_a_r_id:b_a_r_id,
                a_count:a_count

                },
               success: function(data) {
                sessionStorage.setItem("reloading", "insert");
                    document.location.reload();    
               },
                error: function() {
                  alert('Something is wrong');
               }
            });
});

$("#edit_agent").submit(function(form) {
    event.preventDefault();


        var agentquerytype = "update";

        var e_a_id = document.getElementById('e_a_id').value;
        var e_a_code = document.getElementById('e_a_code').value;
        var e_a_name = document.getElementById('e_a_name').value;
        var e_a_address = document.getElementById('e_a_address').value;
        var e_a_city = document.getElementById('e_a_city').value;
        var e_a_pincode = document.getElementById('e_a_pincode').value;
        var e_a_email = document.getElementById('e_a_email').value;
        var e_a_mobile = document.getElementById('e_a_mobile').value;
        var e_a_mop = document.getElementById('e_a_mop').value;
        var e_a_ac_name = document.getElementById('e_a_ac_name').value;
        var e_a_ac_no = document.getElementById('e_a_ac_no').value;
        var e_a_bank_name = document.getElementById('e_a_bank_name').value;
        var e_a_branch = document.getElementById('e_a_branch').value;
        var e_a_ifsc_code = document.getElementById('e_a_ifsc_code').value;
        var e_a_r_id = document.getElementById('e_a_r_id').value;
        
        if($('#e_a_sms_alert').prop('checked') === true)
        {
            document.getElementById('e_a_sms_alert').value = 1;
            
        }
        else
        {
            document.getElementById('e_a_sms_alert').value = 0;
        }

        if($('#e_a_email_alert').prop('checked') === true)
        {
            document.getElementById('e_a_email_alert').value = 1;

        }
        else
        {
            document.getElementById('e_a_email_alert').value = 0;

        }

             var e_a_sms_alert = document.getElementById('e_a_sms_alert').value;
            var e_a_email_alert = document.getElementById('e_a_email_alert').value;
     
         $.ajax({
               url: 'agent/agent_query.php',
               type: 'POST',
               data: {agentquerytype: agentquerytype,
                e_a_id:e_a_id,
                e_a_code:e_a_code,
                e_a_name:e_a_name,
                e_a_address:e_a_address,
                e_a_city:e_a_city,
                e_a_pincode:e_a_pincode,
                e_a_email:e_a_email,
                e_a_mobile:e_a_mobile,
                e_a_sms_alert:e_a_sms_alert,
                e_a_email_alert:e_a_email_alert,
                e_a_mop:e_a_mop,
                e_a_ac_name:e_a_ac_name,
                e_a_ac_no:e_a_ac_no,
                e_a_bank_name:e_a_bank_name,
                e_a_branch:e_a_branch,
                e_a_ifsc_code:e_a_ifsc_code,
                e_a_r_id:e_a_r_id
},
               success: function(data) {
                // alert(data);
                if(data=1)
                {
                                   $('#update').toast('show');   

                }
                else
                {
                                   $('#updatefailed').toast('show');   

                }
              $('#get_details').click();
               },
                error: function() {
                  alert('Something is wrong');
               }
            });
       });

            

$("#edit_agent_splinc").submit(function(form) {
     event.preventDefault();


        var agentquerytype = "splincupdate";

        var splinc_a_id = document.getElementById('splinc_a_id').value;
        var splinc_a_code = document.getElementById('splinc_a_code').value;
        var splinc_value = document.getElementById('splinc_value').value;
        var splinc_value_bm = document.getElementById('splinc_value_bm').value;
        $.ajax({
               url: 'agent/agent_query.php',
               type: 'POST',
               data: {agentquerytype: agentquerytype,
                splinc_a_id:splinc_a_id,
                splinc_a_code:splinc_a_code,
                splinc_value:splinc_value,
                splinc_value_bm:splinc_value_bm
                },
               success: function(data) {
               $('#get_details').click();
               $('#update').toast('show');    
               },
                error: function() {
                  alert('Something is wrong');
               }
            });

        });          

function a_spl_inc(e) {
    document.getElementById('splinc_a_id').value = document.getElementById('t_a_id['+e+']').value;
 document.getElementById('splinc_a_code').value = document.getElementById('t_a_code['+e+']').value;
 document.getElementById('splinc_value').value = document.getElementById('t_a_spl_inc['+e+']').value;
 document.getElementById('splinc_value_bm').value = document.getElementById('t_a_spl_inc_bm['+e+']').value;
}
           

function a_edit(e)
{
 document.getElementById('e_a_id').value = document.getElementById('t_a_id['+e+']').value;
 document.getElementById('e_a_code').value = document.getElementById('t_a_code['+e+']').value;
document.getElementById('e_a_name').value = document.getElementById('t_a_name['+e+']').value;
document.getElementById('e_a_address').value = document.getElementById('t_a_address['+e+']').value;
document.getElementById('e_a_city').value = document.getElementById('t_a_city['+e+']').value;
document.getElementById('e_a_pincode').value = document.getElementById('t_a_pincode['+e+']').value;
document.getElementById('e_a_email').value = document.getElementById('t_a_email['+e+']').value;
document.getElementById('e_a_mobile').value = document.getElementById('t_a_mobile['+e+']').value;
document.getElementById('e_a_r_id').value = document.getElementById('t_a_route_id['+e+']').value;

if(document.getElementById('t_a_sms_alert['+e+']').value==1)
{
    document.getElementById('e_a_sms_alert').checked = true;
}
else
{
     document.getElementById('e_a_sms_alert').checked = false;
}

if(document.getElementById('t_a_email_alert['+e+']').value==1)
{
    document.getElementById('e_a_email_alert').checked = true;
}
else
{
     document.getElementById('e_a_email_alert').checked = false;
}


document.getElementById('e_a_mop').value = document.getElementById('t_a_mop['+e+']').value;
document.getElementById('e_a_ac_name').value = document.getElementById('t_a_ac_name['+e+']').value;
document.getElementById('e_a_ac_no').value = document.getElementById('t_a_ac_no['+e+']').value;
document.getElementById('e_a_bank_name').value = document.getElementById('t_a_bank_name['+e+']').value;
document.getElementById('e_a_branch').value = document.getElementById('t_a_branch['+e+']').value;
document.getElementById('e_a_ifsc_code').value = document.getElementById('t_a_ifsc_code['+e+']').value;

}

function get_route(e)
{
    $('#r_id').val('');
     $('#r_id').attr('disabled','disabled');

    var agentquerytype = "get_route";
    var c_value = e;
    var c_id= $('#centers').find('option[value="' +c_value + '"]').attr('id');
    
  $.ajax({
                  url: 'agent/agent_query.php',
                  type: 'POST',
                  data: {agentquerytype:agentquerytype,
                    c_id:c_id},
                  success: function(data) {

                      $('#r_id_options').html(data); 
                       $('#r_id').attr('disabled',false);
                     
                      
                  },
                   error: function() {
                     alert('Something is wrong');
                  }
               });
}

function get_route1(e)
{
    $('#a_r_id').val('');
    $('#a_code').val('');
         $('#a_r_id').attr('disabled','disabled');
     $('#addform').attr('disabled','disabled');
     $('#addbtn').hide();

    var agentquerytype = "get_route";
    var c_value = e;
    var c_id= $('#centers').find('option[value="' +c_value + '"]').attr('id');
    
  $.ajax({
                  url: 'agent/agent_query.php',
                  type: 'POST',
                  data: {agentquerytype:agentquerytype,
                    c_id:c_id},
                  success: function(data) {

                      $('#r_id_options1').html(data); 
                       $('#a_r_id').attr('disabled',false);
                       $('#addform').attr('disabled',false);
     $('#addbtn').show();
     $('#a_r_id').focus();

                  },
                   error: function() {
                     alert('Something is wrong');
                  }
               });
}

 function a_delete(e){
           var d_a_id = e;
            var agentquerytype = "delete";
           if(confirm('Are you sure to remove this record ?'))
           {
            $.ajax({
                  url: 'agent/agent_query.php',
                  type: 'POST',
                  data: {d_a_id:d_a_id,
                    agentquerytype:agentquerytype},
                  success: function(data) {
                    $('#delete').toast('show');
                    $('#get_details').click();
                  },
                   error: function() {
                     alert('Something is wrong');
                  }
               });
    
           }
       }

       function getbranchname(){
            var agentquerytype = "ifsc";
    var ifsc = document.getElementById('a_ifsc_code').value;
  $.ajax({
                  url: 'https://ifsc.razorpay.com/'+ifsc,
                  type: 'GET',
                 
                  success: function(data) {
                   document.getElementById('a_branch').value = data['BRANCH'];
                   document.getElementById('a_bank_name').value = data['BANK'];
                  },
                   error: function() {
                    document.getElementById('a_ifsc_code').value='';
                    document.getElementById('a_ifsc_code').focus();
                  }
               });

  
}
function getbranchname1(){
            var agentquerytype = "ifsc";
    var ifsc = document.getElementById('e_a_ifsc_code').value;
  $.ajax({
                  url: 'https://ifsc.razorpay.com/'+ifsc,
                  type: 'GET',
                 
                  success: function(data) {
                   document.getElementById('e_a_branch').value = data['BRANCH'];
                   document.getElementById('e_a_bank_name').value = data['BANK'];
                  },
                   error: function() {
                    document.getElementById('e_a_ifsc_code').value='';
                    document.getElementById('e_a_ifsc_code').focus();
                  }
               });

  
}

            </script>
     
    </body>
</html>
