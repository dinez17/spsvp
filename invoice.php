<?php 
$page_id = 28;
include("controller_db/controller_db.php");
include 'check_token.php';
$export_title = "Invoice";
$d1 = date('Y-m-d');


$result_rawmilk_rate = "SELECT comp_raw_milk_rate FROM company_profile WHERE comp_code = ".$_SESSION["mp_usercomp"]."";
                            $rawmilk_rate_result = $mysqli->query($result_rawmilk_rate); 
                            $row_rawmilk_rate = mysqli_fetch_assoc($rawmilk_rate_result);

$result_vendor = "SELECT * FROM vendor_details WHERE vendor_status = 'ACTIVE' AND vendor_comp_code = ".$_SESSION["mp_usercomp"]." ORDER BY vendor_id ASC";
                            $vendor_result = $mysqli->query($result_vendor); 
                            $row_vendor = mysqli_fetch_assoc($vendor_result);
$total_vendor_rows = mysqli_num_rows($vendor_result);

$result_product = "SELECT * FROM product_details WHERE product_comp_code = ".$_SESSION["mp_usercomp"]." ORDER BY product_id ASC";
                            $product_result = $mysqli->query($result_product); 
                            $row_product = mysqli_fetch_assoc($product_result);
$total_product_rows = mysqli_num_rows($product_result);
?>
<!DOCTYPE html>
<html lang="en">
   <?php include 'header.php'; ?>
    <body>
        <?php include 'nav_bar.php';
         ?>

            
        <!-- Page content-->
        <br>
        <div class="container-fluid">
        
           
            <div class="card" id="card-pre" style="display: none;">
                
                
       <div class="card-header row">
    <div class="col-11 text-center">
    <strong class="test"> <?php echo $export_title;?></strong></div>
    <div class="col-1">
   <input type="button" name="linvoice" id="linvoice" value="List Invoice" class="btn btn-secondary btn-sm "  onclick="window.location.href='list-invoice.php'">
 </div>
  </div>
  <form id="form_billing" method="post" action="invoice/insert_invoice.php">
  <div class="card-body">
    <div class="form-group row">
  <label for="cpyname" class="col-sm-3 col-form-label">Company/Dealer Name</label>
  <div class="col-sm-3">
    <input list="dlrdetails" name="cpyname" id="cpyname" required class="form-control nosplchar form-control-sm cpyname" autocomplete="off" onchange="this.readOnly=true" autofocus>
    <datalist id="dlrdetails">
    <?php 

if($total_vendor_rows>0)
{
  do
  {
    ?>
    <option id="<?php echo $row_vendor['vendor_id']; ?>" op_bal="<?php echo $row_vendor['vendor_op_bal']; ?>" address="<?php echo $row_vendor['vendor_address1'].', '.$row_vendor['vendor_address2'].', '.$row_vendor['vendor_city'];?>" state="<?php echo $row_vendor['vendor_state']; ?>" value="<?php echo strtoupper($row_vendor['vendor_name'].'-'.$row_vendor['vendor_code'])?>" 
        
        >
    <?php 
    }while($row_vendor = mysqli_fetch_assoc($vendor_result));
}   
      ?>  
</datalist>
  </div>
  <label class="col-sm-2 col-form-label" for="inv_date" >Invoice Date</label>
  <div class="col-sm-3">
    <input type="hidden" name="role" id="role" value="<?php echo $_SESSION["mp_usergroup"];?>">
    <input type="date" name="inv_date" 
    <?php if($_SESSION["mp_userrole"]=="ADMIN" || $_SESSION["mp_userrole"]=="Manager")
    {
      ?>
     
      <?php
    }
    else
    {
      ?>
      min="<?php echo date('Y-m-d'); ?>" readonly
      <?php
      }
      ?> max="<?php echo date('Y-m-d'); ?>" class="form-control form-control-sm" id="inv_date" value="<?php echo $d1;?>" required >
    <input type="hidden" name="statecode"  id="statecode" class="form-control form-control-sm">
    <input type="hidden" name="inv_dlrid" class="form-control form-control-sm" id="inv_dlrid">
    
    <input type="hidden" name="compstatecode" class="form-control form-control-sm" id="compstatecode" value="<?php echo $_SESSION["mp_comp_state"];?>">

  </div>
  </div>
<div class="form-group row">
    <label for="cpyadd" class="col-sm-3 col-form-label">Address</label>
    <div class="col-sm-3">
      <textarea name="inv_dlr_addr" id="inv_dlr_addr" class="form-control form-control-sm" rows="3" readonly></textarea>
    </div>
    <label for="inv_dlr_rcode" class="col-sm-2 col-form-label"><p class="mt-2">Opening Bal</p></label>
    <div class="col-sm-3">
      <p class="mt-2">
           <input type="text" name="inv_dlr_opbal" class="form-control form-control-sm" id="inv_dlr_opbal" readonly></p>
    </div>
  </div>


</div>
<div class="row">
<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
<table class="table table-bordered table-hover table-sm" width="100%" id="invoiceItem">
<tr>
<th width="100px">CODE</th>
<th >ITEM NAME</th>
<th >FAT</th>
<th >SNF</th>
<th >TS</th>
<th >TS RATE</th>
<th >QTY</th>
<th >RATE</th>
<th  class="d-none">TOTAL</th>
<th  class="d-none" width="90px">CGST</th>
<th  class="d-none" width="110px">AMT</th>
<th  class="d-none" width="90">SGST</th>
<th  class="d-none" width="110px">AMT</th>
<th  class="d-none" width="90px">IGST</th>
<th  class="d-none" width="110px">AMT</th>
<th  class="d-none">DISC</th>
<th class="d-none">AMT</th>
<th  class="text-center">TOTAL</th>
<th></th>
</tr>
<datalist id="pdetails">
    <option 
      id=1 pname="RAW CHILLED MILK"
     
       rate = "<?php echo $row_rawmilk_rate['comp_raw_milk_rate'];?>" value="1"><?php echo strtoupper('RAW CHILLED MILK'); ?>
     <?php 

     if($total_product_rows>0)
     {
        do
        {
      ?>
      <option 
      id="<?php echo $row_product['product_id']; ?>" pname="<?php echo strtoupper($row_product['product_name']); ?>" 
      pdesc="<?php echo strtoupper($row_product['product_desc']); ?>"
       rate = "<?php echo $row_product['product_rate']; ?>" value="<?php echo $row_product['product_id']; ?>"><?php echo strtoupper($row_product['product_name']); ?>
        <?php
        }while($row_product = mysqli_fetch_assoc($product_result));
      }
      ?>
</datalist>
<tr id="1">
  <td><input list="pdetails" name="productname[]" id="productname_01" class="form-control nosplchar form-control-sm text-upper pname" autocomplete="off"></td>
<td>
<input type="text" name="prname[]" id="prname_01"  class="form-control  form-control-sm prname" autocomplete="off" readonly>

  </td>

<td><input type="number" step="0.01" name="fat[]" id="fat_01" value='0' class="form-control form-control-sm fat" autocomplete="off" onchange="ts(1)"></td>
<td><input type="number" step="0.01" name="snf[]" id="snf_01" value='0' class="form-control form-control-sm snf" autocomplete="off" onchange="ts(1)"></td>
<td><input type="number" step="0.01" name="ts[]" id="ts_01" value='0' class="form-control form-control-sm ts" autocomplete="off" readonly></td>
<td><input type="number" step="0.01" name="tsrate[]" id="tsrate_01" value='0' class="form-control form-control-sm tsrate" autocomplete="off" onchange="tsrate(1)"></td>
  


<td><input type="number" step="0.00" name="quantity[]" id="quantity_01" value="0" class="form-control form-control-sm quantity allow_decimal" autocomplete="off" onchange="if(this.value==0)this.value=1;calc();" onkeyup="calc();" onblur='getrow(this.value);readonly1(1);' onfocus="this.value=1;calc();">
<input type="hidden" name="pid[]" id="pid_01" value='0' class="form-control form-control-sm pid" autocomplete="off">


</td>
<td><input type="number" step="0.01" name="price[]" id="price_01" value='0' class="form-control form-control-sm price" onchange="calc();" onkeyup="calc();" autocomplete="off" readonly></td>

<td class="d-none"><input type="number" name="a_rate[]" id="a_rate_01" value='0' class="form-control form-control-sm a_rate" autocomplete="off" readonly></td>
<td class="d-none"><input type="number" name="cgstp[]" id="cgstp_01" value='0' class="form-control form-control-sm cgstp" autocomplete="off" readonly></td>
<td class="d-none"><input type="number" name="cgsta[]" id="cgsta_01" value='0' class="form-control form-control-sm cgsta" autocomplete="off" readonly></td>
<td class="d-none"><input type="number" name="sgstp[]" id="sgstp_01" value='0' class="form-control form-control-sm sgstp" autocomplete="off" readonly></td>
<td class="d-none"><input type="number" name="sgsta[]" id="sgsta_01" value='0' class="form-control form-control-sm sgsta" autocomplete="off" readonly></td>
<td class="d-none"><input type="number" name="igstp[]" id="igstp_01" value='0' class="form-control form-control-sm igstp" autocomplete="off" readonly></td>
<td class="d-none"><input type="number" name="igsta[]" id="igsta_01" value='0' class="form-control form-control-sm igsta" autocomplete="off" readonly></td>
<td class="d-none"><input type='number' name='tdiscp[]' id='tdiscp_01' value='0' class='form-control form-control-sm tdiscp' autocomplete='off' readonly></td>
<td class="d-none"><input type='number' name='tdisca[]' id='tdisca_01' value='0' class='form-control form-control-sm tdisca' autocomplete='off' readonly></td>

<td><input type="number" name="total[]" id="total_01" value='0' class="form-control form-control-sm total" autocomplete="off" readonly></td>
<td><input class='btn btn-danger' type='button' value='-' onfocus="readonly1(1);" /></td>
</tr>
</table>
<div class="form-group row">
  <label class="col col-form-label d-none" for="totalitem">Total Item</label>
  <div class="col">
    <input type="number" name="totalitem" class="form-control form-control-sm totalitem d-none" readonly id="totalitem">
  </div>
  <label class="col col-form-label" for="totalqty">Total Qty</label>
  <div class="col">
    <input type="number" name="totalqty" class="form-control form-control-sm totalqty" readonly id="totalqty">
  </div>
  
 <label class="col-2 col-form-label" for="billsubamt">Sub Total</label>
  <div class="col-2">
    <input type="number" name="billsubamt" class="form-control form-control-sm billsubamt" readonly id="billsubamt">
  </div>
</div>
<div class="form-group row">
  
  <label class="col col-form-label d-none" for="billtaxamt">Total Tax</label>
  <div class="col">
    <input type="number" name="billtaxamt" class="form-control form-control-sm billtaxamt d-none" readonly id="billtaxamt">
  </div>
  
  <label class="col col-form-label d-none" for="billdisc">Trade Discount</label>
  <div class="col">
    <input type="number" name="billdisc" class="form-control form-control-sm billdisc d-none" readonly id="billdisc">
  </div>

  <label class="col-2 col-form-label" for="billtotamt">Grand Total</label>
  <div class="col-2">
    <input type="number" name="billtotamt" class="form-control form-control-sm billtotamt" readonly id="billtotamt">
  </div>
</div>
<input type="hidden" name="MM_insert" id="MM_insert" value="billcreate">
<button type="submit" class="form-control bg-info generate_inv">SAVE</button>

<div style="height:50px"></div>
</div>

</div>

</form>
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
    $('#cpyname').focus();

}
$('.generate_inv').click(function(){
    $('#card-pre').hide();
        $('#pre_load').show();
$('#form_billing').submit();
});

$('#form_billing').on('keydown', 'input, select', function(e) {
      if (e.key === "Enter") {
        var self = $(this), form = self.parents('form:eq(0)'), focusable, next;
        focusable = form.find('input').filter(':visible').not(':input[readonly]');
        next = focusable.eq(focusable.index(this)+1);
        if (next.length) {
          next.select();
            next.focus();
        } 
        
        
        return false;
    }
    
});

$("#form_billing").submit(function(form){
  event.preventDefault();
});

$('#cpyname').on("blur", function (e) {
  
var dlr_name = $(this).val();
var dlr_id = $('#dlrdetails').find('option[value="' +dlr_name + '"]').attr('id');

if(dlr_id>0)
{
    var vendorquerytype = 'getop_bal';
  $.ajax({
               url: 'vendor/vendor_query.php',
               type: 'POST',
               data: {dlr_id: dlr_id,
                vendorquerytype:vendorquerytype},
               success: function(data) {
                  document.getElementById('inv_dlr_opbal').value=parseFloat(data)+parseFloat($('#dlrdetails').find('option[value="' +dlr_name + '"]').attr('op_bal'));
               
               },
                error: function() {
                  alert('Something is wrong');
               }
            });
document.getElementById('inv_dlrid').value = $('#dlrdetails').find('option[value="' +dlr_name + '"]').attr('id');
document.getElementById('inv_dlr_addr').value = $('#dlrdetails').find('option[value="' +dlr_name + '"]').attr('address');
document.getElementById('statecode').value =  $('#dlrdetails').find('option[value="' +dlr_name + '"]').attr('state');

  state();
}
else
{
  $('#cpyname').focus();  
}
 });



 function state()
{
  var statecode1 = document.getElementById('statecode').value;
  var compstatecode1 = document.getElementById('compstatecode').value;
  if(statecode1==compstatecode1)
  {
    
    $('#invoiceItem tbody tr').each(function(i, element) {
    var html = $(this).html();
    if(html!='')
    {         
    $(this).find('.igstp').prop("value",0);
    $(this).find('.igsta').prop("value",0);   
    }
    });
  }
  else
  {
    
    $('#invoiceItem tbody tr').each(function(i, element) {
    var html = $(this).html();
    if(html!='')
    {         
    $(this).find('.cgstp').prop("value",0);
    $(this).find('.cgsta').prop("value",0);
    $(this).find('.sgstp').prop("value",0);
    $(this).find('.sgsta').prop("value",0);
    }
    });
  }
  
}

$(document).keydown(function(objEvent) {
    if (objEvent.keyCode == 9) {  //tab pressed
        objEvent.preventDefault(); // stops its action
    }
});


$('#invoiceItem').on("blur", ".pname", function (e) {
  var p_name = $(this).val();
    if(p_name!=="")
  {

  p_id= $('#pdetails').find('option[value="' +p_name + '"]').attr('id');
  prname= $('#pdetails').find('option[value="' +p_name + '"]').attr('pname');
  prate= $('#pdetails').find('option[value="' +p_name + '"]').attr('rate');
  pdesc= $('#pdetails').find('option[value="' +p_name + '"]').attr('pdesc');
  
  pcgstp = 0;
  psgstp = 0;
  pigstp = 0;
 

if(p_name==0)
{
  document.getElementById("invoice-form").submit();
}
else
{
if(prname==null || prname=="")
{
  $(this).focus();
}
else
{
  var $classid = $(this).attr('id');
  $selectrow = parseInt($classid.substr($classid.length - 2), 10);
  document.getElementById('pid_0'+$selectrow).value = p_id;
  document.getElementById('prname_0'+$selectrow).value = prname;
  document.getElementById('price_0'+$selectrow).value = prate;
  document.getElementById('cgstp_0'+$selectrow).value = pcgstp;
  document.getElementById('sgstp_0'+$selectrow).value = psgstp;
  document.getElementById('igstp_0'+$selectrow).value = pigstp;
  

// prod_disc(dlr_id,p_id,$selectrow);
  
  state();
  calc();
}
}
}
else
{
    $(this).focus();
}
});


function calc()

{
  
  $('#invoiceItem tr').each(function(i, element) {
        var html = $(this).html();
    if(html!='')
    {         
      var qty = parseFloat($(this).find('.quantity').val());
      var disc = parseFloat($(this).find('.tdiscp').val());

      var price = parseFloat($(this).find('.price').val());
      var cgstp = parseFloat($(this).find('.cgstp').val()/100);
      var sgstp = parseFloat($(this).find('.sgstp').val()/100);
      var igstp = parseFloat($(this).find('.igstp').val()/100);
     
      var cgsta = ((qty*price)*cgstp);
      var sgsta = ((qty*price)*sgstp);
      var igsta = ((qty*price)*igstp);
      var a_rate = (qty*price);
      var discamt = qty*disc;

      $(this).find('.a_rate').val((qty*price).toFixed(2));
      $(this).find('.tdisca').val(discamt.toFixed(2));

      $(this).find('.cgsta').val(cgsta.toFixed(2));
      $(this).find('.sgsta').val(sgsta.toFixed(2));
      $(this).find('.igsta').val(igsta.toFixed(2));


      var rate =  parseFloat($(this).find('.a_rate').val());
var cgsta = parseFloat($(this).find('.cgsta').val());
var sgsta = parseFloat($(this).find('.sgsta').val());
var igsta = parseFloat($(this).find('.igsta').val());

      $(this).find('.total').val((rate+cgsta+sgsta+igsta-discamt).toFixed(2));
      
      calc_total();
    }
    });
}
function calc_total()
{
  total=0;
  $('.total').each(function() {
        total += parseFloat($(this).val());
    });
  
  taxamount=parseFloat("0.00");
  tqty = 0;
  tcrate = parseFloat("0.0");
  a_rate=parseFloat("0.00");
  cgst=parseFloat("0.00");
  sgst=parseFloat("0.00");
  igst=parseFloat("0.00");
  totdisca=parseFloat("0.00");

  $('.quantity').each(function() {
        tqty += parseFloat($(this).val());
    });
  
$('.a_rate').each(function() {
        a_rate += parseFloat($(this).val());
    });

  $('.cgsta').each(function() {
        cgst += parseFloat($(this).val());
    });
  $('.sgsta').each(function() {
        sgst += parseFloat($(this).val());
    });
  $('.igsta').each(function() {
        igst += parseFloat($(this).val());
    });
    $('.tdisca').each(function() {
        totdisca += parseFloat($(this).val());
    });

  
  tax_sum=cgst+sgst+igst;

  $('#billtaxamt').val(tax_sum.toFixed(2));
  $('#billsubamt').val(a_rate.toFixed(2));
  $('#billdisc').val(totdisca.toFixed(2));

  $('#billtotamt').val((total).toFixed(2));

  $('#totalqty').val(tqty);
}

 function pageScroll() {
    window.scrollBy(0,1);
    }

$get_lastID = function(){
    pageScroll();
    var $id = $('#invoiceItem tr:last-child td:first-child input').attr("id");
    $lastChar = parseInt($id.substr($id.length - 2), 10);
    $lastqty = document.getElementById('quantity_0'+$lastChar).value;
    document.getElementById('totalitem').value = $lastChar;
    $lastChar = $lastChar + 1;
    $newRow = "<tr id="+$lastChar+"> \
    <td><input list='pdetails' name='productname[]' id='productname_0"+$lastChar+"' class='pname form-control nosplchar form-control-sm text-upper' autocomplete='off' onblur='getproduct(this.value)' autofocus></td>\
<td><input name='prname[]' id='prname_0"+$lastChar+"' class='prname form-control  form-control-sm text-upper' autocomplete='off' readonly></td>\
<td><input type='number' step='0.01' name='fat[]' id='fat_0"+$lastChar+"' value='0' class='form-control form-control-sm fat' autocomplete='off' onchange='ts("+$lastChar+")'></td>\
<td><input type='number' step='0.01' name='snf[]' id='snf_0"+$lastChar+"' value='0' class='form-control form-control-sm snf' autocomplete='off' onchange='ts("+$lastChar+")'></td>\
<td><input type='number' step='0.01' name='ts[]' id='ts_0"+$lastChar+"' value='0' class='form-control form-control-sm ts' autocomplete='off' readonly></td>\
<td><input type='number' step='0.01' name='tsrate[]' id='tsrate_0"+$lastChar+"' value='0' class='form-control form-control-sm tsrate' autocomplete='off' onchange='tsrate("+$lastChar+")'></td>\
<td><input type='number' step='0.00' name='quantity[]' id='quantity_0"+$lastChar+"' value='0' class='form-control form-control-sm quantity allow_decimal' autocomplete='off' onchange='if(this.value==0)this.value=1;calc();' onblur='getrow(this.value);readonly1(1);' onfocus='calc();'>\
<input type='hidden' name='pid[]' id='pid_0"+$lastChar+"' value='0' class='form-control form-control-sm pid' autocomplete='off' readonly>\
</td>\
<td><input type='number' name='price[]' id='price_0"+$lastChar+"' value='0' class='form-control form-control-sm price' autocomplete='off' readonly></td>\
<td class='d-none'><input type='number' name='a_rate[]' id='a_rate_0"+$lastChar+"' value='0' class='form-control form-control-sm a_rate' autocomplete='off' readonly></td>\
<td class='d-none'><input type='number' name='cgstp[]' id='cgstp_0"+$lastChar+"' value='0' class='form-control form-control-sm cgstp' autocomplete='off' readonly></td>\
<td class='d-none'><input type='number' name='cgsta[]' id='cgsta_0"+$lastChar+"' value='0' class='form-control form-control-sm cgsta' autocomplete='off' readonly></td>\
<td class='d-none'><input type='number' name='sgstp[]' id='sgstp_0"+$lastChar+"' value='0' class='form-control form-control-sm sgstp' autocomplete='off' readonly></td>\
<td class='d-none'><input type='number' name='sgsta[]' id='sgsta_0"+$lastChar+"' value='0' class='form-control form-control-sm sgsta' autocomplete='off' readonly></td>\
<td class='d-none'><input type='number' name='igstp[]' id='igstp_0"+$lastChar+"' value='0' class='form-control form-control-sm igstp' autocomplete='off' readonly></td>\
<td class='d-none'><input type='number' name='igsta[]' id='igsta_0"+$lastChar+"' value='0' class='form-control form-control-sm igsta' autocomplete='off' readonly></td>\
<td class='d-none'><input type='number' name='tdiscp[]' id='tdiscp_0"+$lastChar+"' value='0' class='form-control form-control-sm tdiscp' autocomplete='off' readonly></td>\
<td class='d-none'><input type='number' name='tdisca[]' id='tdisca_0"+$lastChar+"' value='0' class='form-control form-control-sm tdisca' autocomplete='off' readonly></td>\
<td><input type='number' name='total[]' id='total_0"+$lastChar+"' value='0' class='form-control form-control-sm total' autocomplete='off' readonly></td>\
    <td><input class='btn btn-danger del_ExpenseRow' type='button' value='-' onfocus='readonly1("+$lastChar+");'/></td> \
            </tr>";
        
    return $newRow;


}

$('#add_ItemRow').click(function(){
        $get_lastID();
        
    $('#invoiceItem tbody').append($newRow);

});


function ts(arg){
var fat = document.getElementById('fat_0'+arg).value;
var snf = document.getElementById('snf_0'+arg).value;
document.getElementById('ts_0'+arg).value= (parseFloat(fat)+parseFloat(snf)).toFixed(2);
calc(arg);

}

function tsrate(arg) {
var tsrate = document.getElementById('tsrate_0'+arg).value;
var fat = document.getElementById('fat_0'+arg).value;
var snf = document.getElementById('snf_0'+arg).value;
var rate = (((parseFloat(fat)+parseFloat(snf))*parseFloat(tsrate))/100);
document.getElementById('price_0'+arg).value = rate.toFixed(4);
calc(arg);
  // body...
}


function getrow(e) {
     if(e==0)
    {
        var $id = $('#invoiceItem tr:last-child td:first-child input').attr("id");
        $lastChar = parseInt($id.substr($id.length - 2), 10);
        $('#quantity_0'+$lastChar).focus();

    }
    else
    {

    $get_lastID();
    if($lastqty>0)
    {
    $('#invoiceItem tbody').append($newRow);
    calc();
  }
    state();
    
    }
 
}

$("#invoiceItem").on('click', '.del_ExpenseRow', function () {
    $(this).closest('tr').remove();
    document.getElementById('totalitem').value = parseInt(document.getElementById('totalitem').value)-1;
    calc();
});


function readonly1(e)
{
  // document.getElementById('quantity_0'+e).readOnly=true;
  $('#quantity_0'+e).removeAttr("onfocus");
}
        </script>
    </body>
</html>
