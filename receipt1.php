<?php include("controller_db/controller.php");
include "check_token.php";
?>
<!DOCTYPE html>
<html>
<head>
  <title>Receipt - <?php echo $row_develop['company_name'];?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" href="img/logo.png" type="image/gif" sizes="16x16">        
  <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
  <link rel="stylesheet" type="text/css" href="css/font-awesome.css">
  <link rel="stylesheet" type="text/css" href="css/style.css">
   <link rel="stylesheet" href="css/animate.min.css">
   <link href="css/jquerysctipttop.css" rel="stylesheet" type="text/css">
  <link href="css/all.css" rel="stylesheet">
  <link rel="stylesheet" href="css/bootnavbar.css">

  <link rel="stylesheet" href="css/toastr.min.css">
<style type="text/css">
  .text-upper{
  text-transform: uppercase;
}
</style>
</head>
<body>
<?php include "menu.php";?>

<div class="content">
  <div class="container" style="margin-top: 15px;">
    <div class="card">
      
  <div class="card-header text-center">
    <strong> <i class="fas fa-rupee-sign"></i>Milk Payment Receipt</strong> 
     <a href="list-receipt.php">
   <button class="btn btn-success btn-sm pull-right"> Receipt list </button></a>
  </div>
  
  <div class="card-body">
    <form name="add-receipt" id="add-receipt" method="POST" onsubmit="return formval()" action="insert-query-receipt.php" autocomplete="off">
    <div class="form-group row">
      <label for="dealer-route" class="col-form-label col-sm-12 col-md-2">Route</label>
      <br>
      <div class="col-sm-12 col-md-3">
        <input list="routelist" id="dlr_route" name="dlr_route" autofocus required class="form-control form-control-sm">

       
          <datalist id='routelist'>
           
          <?php 
        foreach ($routeid as $value => $records) {
          if($routestatus[$value]=="ACTIVE")
          {
            echo "<option rcode=".$routeid[$value]." value=".strtoupper($routename[$value].'-'.$routecode[$value]);
            if(isset($_GET['rcode']) && $_GET['rcode'] != "")
            {
              if($routeid[$value]==$_GET['rcode'])
                echo " Selected";
            }

          echo ">".strtoupper($routename[$value].'-'.$routecode[$value])."</option>";
        }
          }
          ?>
          </datalist>
     
      </div>
      <div class="col-md-1"></div>
        <label class=" col-md-2 col-sm-12 col-form-label">Dealer Address</label>
        <div class="col-sm-12 col-md-3">
          <textarea class="dlradd form-control form-control-sm" id="dlradd" name="dlradd"  readonly></textarea>
        </div>
      </div>
      <div class="form-group row">
        <label for="dealername" class="col-sm-12 col-md-2 col-form-label" >Dealer Name</label>
        <div class="col-sm-12 col-md-3">

        <input list="dlrdetails" name="cpyname" id="cpyname" required class="form-control form-control-sm cpyname" autocomplete="off">
           <datalist id='dlrdetails'>
           </datalist>
    
        <input type="hidden" name="hdid" class="hdid" id="hdid">
        <input type="hidden" name="hdroute" class="hdroute" id="hdroute">
        <input type="hidden" name="rcptquerytype" class="rcptquerytype" id="rcptquerytype" value="insert">
        <input type="hidden" name="hdate" class="hdate" id="hdate" value="<?php echo date('Y-m-d');?>">

      </div>
        <div class="col-md-1"></div>
        <label class="col-md-2 col-sm-12 col-form-label">Mobile Number</label>
        <div class="col-sm-12 col-md-3" >
          <input type="text" name="mobile" id="mobile" class="form-control-sm form-control mobile allow_decimal" readonly>
        </div>

      </div>
       <div class="form-group row">
       
        <label class="col-md-2 col-sm-12 col-form-label">Receipt Amount <i class="fa fa-rupee-sign"></i></label>
        <div class="col-sm-12 col-md-3" >
          <input type="text" name="ramount" class="form-control-sm form-control ramount allow_decimal" id="ramount" value="0.00" required >
        </div>
        <div class="col-md-1"></div>
         <label class=" col-md-2 col-sm-12 col-form-label">Total Balance <i class="fa fa-rupee-sign"></i></label>
        <div class="col-sm-12 col-md-3">
          <input type="text" name="totbal" class="form-control-sm form-control totbal allow_decimal" id="totbal" readonly >
        </div>
        
      </div>
          <div class="form-group row">
            <label class="col-form-label col-md-2" for="rpaytype">Payment type</label>
            <div class="col-md-3">
            <select class="form-control form-control-sm rpaytype" id="rpaytype" name="rpaytype">
               <?php 
        foreach ($paytypeid as $value => $records) {
          if($paytypestatus[$value]=="ACTIVE")
          {
            echo "<option value=".$paytypename[$value].">".strtoupper($paytypename[$value])."</option>";
        }
          }
          ?>
            </select>
          </div>
          <div class="col-md-1"></div>
            <label class="col-md-2 col-form-label">Current Bal <i class="fa fa-rupee-sign"></i></label>
            <div class="col-sm-12 col-md-3">
              <input type="text" name="c_bal" id="c_bal" class="form-control form-control-sm" readonly></div>
            </div>
            <div class="form-group row">
              <label class="col-md-2 col-form-label" for="rnote">Payment Note</label>
              <div class="col-md-3 col-sm-12">
              <textarea class="form-control form-control-sm rnote"  id="rnote" name="rnote"></textarea>
              </div>
              <div class="col-md-1"></div>
              <label class="col-md-2 col-sm-12 col-form-label">Crate Bal </label>
              <div class="col-md-3">
                <input type="text"  id="crbal" name="crbal" class="form-control form-control-sm crbal" readonly>
                <input type="hidden" name="inv_dlrsmid" class="form-control form-control-sm" id="inv_dlrsmid" readonly>
              </div>
        </div>
              <div class= "col text-center">
                <button class="btn btn-success " type="submit" id="dlreceipt">Submit   </button>
              </div>
    
    </form>
  </div>
  
</div>
  </div>
</div>
  <?php include "footer.php";?> 
</body>
  <script src="js/jquery.min.js"></script>
  <script src="js/popper.min.js"></script>
<script src="js/custom.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/fontawesomenew.js"></script>
<script src="js/toastr.min.js"></script>
<script src="js/jquery.validate.js"></script>
<script src="js/bootnavbar.js">
   
</script>
<script type="text/javascript">
  $(function () {
            $('#main_navbar').bootnavbar();
        });
</script>

<script type="text/javascript">
  window.onload = function() {
    var reloading = sessionStorage.getItem("reloading");
    var route = sessionStorage.getItem("route");
    if(route!==null)
    {
    document.getElementById('dlr_route').value=route;
            sessionStorage.removeItem("route");
            $( "#dlr_route" ).focus();
  }
    if (reloading=="activate") {
        sessionStorage.removeItem("reloading");
        toastr.success('Dealer Profile Activated Successfully.')
    }
    if (reloading=="deactivate") {
        sessionStorage.removeItem("reloading");
        toastr.error('Dealer Profile De-activated Successfully.')
    }
    if (reloading=="tcupdate") {
        sessionStorage.removeItem("reloading");
        toastr.info('Transportation charges updated successfully.')
    }
    if (reloading=="incupdate") {
        sessionStorage.removeItem("reloading");
        toastr.info('Incentive updated successfully.')
    }
    if (reloading=="edit") {
        sessionStorage.removeItem("reloading");
        toastr.info('Dealer Profile Updated Successfully.')
    }
    if (reloading=="add") {
        sessionStorage.removeItem("reloading");
        toastr.success('Receipt Created Successfully.')
    }
}

$('body').on('keydown', 'input, select, textarea', function(e) {
      if (e.key === "Enter") {
        var self = $(this), form = self.parents('form:eq(0)'), focusable, next;
        focusable = form.find('input, select, textarea').filter(':visible').not(':input[readonly]');
        next = focusable.eq(focusable.index(this)+1);
        if (next.length) {
          next.select();
            next.focus();
        } 
        else
        {
          form.submit();
        }
        
        return false;
    }
    
});


function formval()
{
  let dlrid = document.getElementById('hdid').value;
  if (dlrid == "") {
    toastr.error("Incorrect Dealer Name");
    document.getElementById('cpyname').focus();
    return false;
  }
}


$('#dlr_route').on("blur", function (e) {
  var dlr_route = $(this).val();
dlr_rid= $('#routelist').find('option[value="' +dlr_route + '"]').attr('rcode');
document.getElementById('hdroute').value =dlr_rid;
getdealer(dlr_rid);
});

  function getdealer(d){
    var grcode = d;
    $.ajax({
      url: 'get-query.php',
      type: 'GET',
      data:{
        grcode:grcode
      },
      dataType: 'text',
      success: function(data){
       
        $('#dlrdetails').html(data);
      },
      error: function(){
        alert('Somthing is wrong');
      }
    });
  }

$('#cpyname').on("blur", function (e) {
  
var dlr_name = $(this).val();
dlr_id= $('#dlrdetails').find('option[value="' +dlr_name + '"]').attr('id');
dlr_addr= $('#dlrdetails').find('option[value="' +dlr_name + '"]').attr('address');
dlr_mobile= $('#dlrdetails').find('option[value="' +dlr_name + '"]').attr('mobile');
dlr_opcrates= $('#dlrdetails').find('option[value="' +dlr_name + '"]').attr('opcrates');
dlr_opbalm= $('#dlrdetails').find('option[value="' +dlr_name + '"]').attr('opbalm');
dlr_opbalp= $('#dlrdetails').find('option[value="' +dlr_name + '"]').attr('opbalp');
dlr_smcode= $('#dlrdetails').find('option[value="' +dlr_name + '"]').attr('smcode');
if(dlr_id>0)
{
document.getElementById('hdid').value = dlr_id;
document.getElementById('dlradd').value = dlr_addr;
document.getElementById('mobile').value = dlr_mobile;
document.getElementById('totbal').value = dlr_opbalm;
document.getElementById('crbal').value = dlr_opcrates;
document.getElementById('inv_dlrsmid').value = dlr_smcode;
 $('#ramount').focus();  
}
 });
    
$('#ramount').on("keyup", function (e) {
  var opbal = document.getElementById('totbal').value;
  var ramt =  document.getElementById('ramount').value;
  var bal = opbal-ramt;
   document.getElementById('c_bal').value = bal;
});
  

 
  
</script>
</html>