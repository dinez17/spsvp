<?php

$page_id = 999;
include("controller_db/controller_db.php");
include 'check_token.php';
$comp_code =$_SESSION['mp_usercomp'];

$select_login_company = "SELECT * FROM company_profile WHERE comp_code = $comp_code";
 $login_company_result = $mysqli->query( $select_login_company); 
 $row_login_company = mysqli_fetch_assoc($login_company_result);
?>
<?php
$billidi=0;
if (isset($_GET['billids']) && $_GET['billids']!=='')
{
  $a=$_GET['billids'];
$billid1 = explode(",",$a);
$billidi = count($billid1);
}

if (isset($_GET['billid']) && $_GET['billid']!=='') {
    $billid1[$billidi]=$_GET['billid'];
    $billidi++;
}

if($billidi==0)
{
echo '<script type="text/javascript">
         window.close();
      </script>';
}
else
{
  $sno=0;
  for($j=0;$j<$billidi;$j++)
  {
    $billid = $billid1[$j];
    $select_invoice = "SELECT * FROM user_invoices WHERE order_id = $billid";
 $invoice_result = $mysqli->query( $select_invoice); 
 $row_invoice = mysqli_fetch_assoc($invoice_result);
 $total_invoice_rows = mysqli_num_rows($invoice_result);
 //echo "<script>alert(".$billid.$total_invoice_rows.");</script>";

$inv_id=$row_invoice['order_id'];
$inv_no=$row_invoice['order_inv_no'];
$inv_date=$row_invoice['order_date'];
$inv_to=$row_invoice['order_receiver_id'];
$inv_items=$row_invoice['order_items'];
$inv_qty=$row_invoice['order_qty'];
$inv_amt=$row_invoice['order_amount'];
$inv_tax=$row_invoice['order_total_tax'];
$inv_totamt=$row_invoice['order_grand_total'];

$dlrlist = "SELECT * FROM vendor_details WHERE vendor_id = $inv_to";
 $dlrlist_result = $mysqli->query( $dlrlist); 
 $row_dlrlist = mysqli_fetch_assoc($dlrlist_result);
 $total_dlrlist_rows = mysqli_num_rows($dlrlist_result);


       // $dealer_first_op_bal = $row_dlrlist['vendor_op_bal'];
 // +$row_dealer_bal_check['total_sales']) - $row_dealer_bal_check1['total_receipt']

$dealer_bal_check ="SELECT COALESCE(SUM(order_grand_total),0) AS total_sales FROM user_invoices WHERE order_receiver_id = $inv_to AND order_comp_id = $comp_code";
         $dealer_bal_check_result = $mysqli->query( $dealer_bal_check); 
                            $row_dealer_bal_check = mysqli_fetch_assoc($dealer_bal_check_result);


              $dealer_bal_check1 ="SELECT COALESCE(SUM(user_recpt_amount),0) AS total_receipt FROM user_receipt_details WHERE user_recpt_dlrid = $inv_to AND user_recpt_compid = $comp_code";
         $dealer_bal_check1_result = $mysqli->query( $dealer_bal_check1); 
                            $row_dealer_bal_check1 = mysqli_fetch_assoc($dealer_bal_check1_result);

$dealer_first_op_bal = (floatval($row_dlrlist['vendor_op_bal'])+floatval($row_dealer_bal_check['total_sales']))-floatval($row_dealer_bal_check1['total_receipt']);

$invdate1 = date('d-m-Y',strtotime($inv_date));

$inv_roundoff=$row_invoice['order_roundoff'];
$inv_billedby=$row_invoice['order_user_id'];
$inv_compid=$row_invoice['order_comp_id'];
$inv_timestamp=$row_invoice['order_datetime'];



$select_invoice_item = "SELECT
  *
FROM user_invoice_item
WHERE order_id = $inv_id
";
 $invoice_item_result = $mysqli->query( $select_invoice_item); 
 $row_invoice_item = mysqli_fetch_assoc($invoice_item_result);
 $total_invoice_item_rows = mysqli_num_rows($invoice_item_result);
 

$output = '
<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Invoice - '.$inv_no.' - '.$row_login_company['comp_name'].'</title>

<style type="text/css">

    * {
        font-family: Arial, Helvetica, sans-serif;
    }
    table{
        font-size: x-small;
    }
    tfoot tr td{
        font-weight: bold;
        font-size: x-small;
    }
    .gray {
        background-color: lightgray
    }
  ul{
    list-style-type: none;
}


@media print {
  footer {page-break-after: auto;}
   html {
      height:100vh; 
      margin: 0 !important; 
      padding: 0 !important;
      overflow: hidden;
    }
}

</style>

</head>
<body>';
$state_id = $row_login_company['comp_state'];
$select_state = "SELECT state FROM state_list WHERE id = $state_id";
$state_result = $mysqli->query($select_state); 
 $row_state = mysqli_fetch_assoc($state_result);

 $output.='
 <table height="100%" width="100%">
 <tr><td style="border-top:1px solid #666666;border-bottom:1px solid #666666;border-left:1px solid #666666;border-right:1px solid #666666;">

 <table height="100%" width="100%">
  <tr>
  
<td width="45%" align="left" style="font-size:16px;"><strong>'.$row_login_company['comp_name'].'</strong></td>
  <td width="10%" rowspan="2" align="center">';
  //<img src="userlogo/'.$login_company.'.jpg" width="120" height="60" alt="LOGO">
  $output.='</td>
   
  <td width="45%" align="right" style="font-size:16px; text-transform:uppercase;"><strong>GSTIN : '.$row_login_company['comp_gst'].'<br>FSSAI NO: '.$row_login_company['comp_fssai'].'</strong></td>
 
  
  </tr>
   <tr>
   <td style="font-size:15px; text-transform:uppercase;" width="33.3%" style="font-size:14px;">'.$row_login_company['comp_address1'].','.$row_login_company['comp_address2'].', '.$row_login_company['comp_city'].',<br>'.$row_state['state'].'-'.$row_login_company['comp_pincode'].'<br>Mobile:'.$row_login_company['comp_mobile'].'</td>
  <td width="66.6%" colspan="2" align="right" ></td>
 
  </tr>
  <tr>
  <td></td><td></td><td></td>
  </tr>
  <tr>
  <td colspan="3" style="padding:-3px;">
  <table width="100%" cellpadding="0" cellspacing="0">
  
  <tr>
    <td width="50%" align="left" rowspan="5" style="font-size:15px; padding-left: 10px; border-top:1px solid #666666;border-bottom:1px solid #666666;"><strong>M/S. '.strtoupper($row_dlrlist['vendor_name'].'-'.$row_dlrlist['vendor_code']).'</strong><br>'.strtolower($row_dlrlist['vendor_address1'].','.$row_dlrlist['vendor_address2'].','.$row_dlrlist['vendor_city'].'-'.$row_dlrlist['vendor_pincode']).'.';
  if($row_dlrlist['vendor_gst']<>'-')
  {
  $output .= '<br>GSTIN :'.$row_dlrlist['vendor_gst'];
}


  $output .= '<br><img src="assets/img/mob.png" width="15" height="15" alt="LOGO"> '.$row_dlrlist['vendor_mobile'].'</td>
    <td style="border-top:1px solid #666666;border-bottom:1px solid #666666;border-left:1px solid #666666;font-size:15px; padding: 5px;">
  Invoice No</td>
  <td width="2%" style="border-top:1px solid #666666;border-bottom:1px solid #666666;font-size:15px; padding: 5px;">:</td>
  <td style="border-top:1px solid #666666;border-bottom:1px solid #666666;font-size:15px; padding: 5px;">'.$inv_no.'</td>
  </tr>
  <tr>
    <td style="border-top:1px solid #666666;border-bottom:1px solid #666666;border-left:1px solid #666666;font-size:15px; padding: 5px;">
  Date of Invoice</td>
  <td width="2%" style="border-top:1px solid #666666;border-bottom:1px solid #666666;font-size:15px; padding: 5px;">:</td>
  <td style="border-top:1px solid #666666;border-bottom:1px solid #666666;font-size:15px; padding: 5px;">'. date('d-m-Y',strtotime($inv_date)).'</td>
  </tr>
</table>
</td>
  </tr>
   <tr>
  <td colspan="3">
  <table width="100%" cellspacing="0" style="font-size:14px; ">
 ';
  $sumcgsta=0;
  $sumsgsta=0;
   $sumigsta=0;
   $sumAvalue=0;
   $sumtdisca=0;
 $sumqty=0;
    if($row_login_company['comp_state'] == $row_dlrlist['vendor_state'])
    {
      $output .='
      <tr align="center">
    <td rowspan="2" style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;" width="5px">S.No</td>
    <td rowspan="2" style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">Product Description</td>
  <td rowspan="2" style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">HSN</td>
  <td rowspan="2" style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">Qty</td>
    <td rowspan="2" style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">Rate</td>
    <td rowspan="2" style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">Amount</td>
    <td colspan="2" style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">CGST</td>
    <td colspan="2" style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">SGST</td>
  
    <td rowspan="2" style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;border-right:1px solid #666666; ">Total</td>
  </tr>
  <tr align="center">
    <td style="border-left:1px solid #666666;border-bottom:1px solid #666666;">%</td>
    <td style="border-left:1px solid #666666;border-bottom:1px solid #666666;">AMT</td>
    <td style="border-left:1px solid #666666;border-bottom:1px solid #666666;">%</td>
    <td style="border-left:1px solid #666666;border-bottom:1px solid #666666;">AMT</td>

  
  </tr>';
  $sno = 0;
  
  do
  {
    $item_code = $row_invoice_item['item_id'];
if($item_code==1)
{
  $pname = 'RAW CHILLED MILK';
  $phsn = '04021010';
  $punit = 'ltrs';
  $pdescription = '<br>FAT : '.number_format($row_invoice_item['order_item_fat'],2).'
  <br>SNF : '.number_format($row_invoice_item['order_item_snf'],2).'
  <br>TS VALUE : '.number_format($row_invoice_item['order_item_ts'],2).'
  <br>TS RATE : '.number_format($row_invoice_item['order_item_tsrate'],2).'';
}
else
{
  $select_product = "SELECT
  *
FROM product_details
WHERE product_code = $item_code AND product_comp_code = $comp_code
";
 $product_result = $mysqli->query( $select_product); 
 $row_product = mysqli_fetch_assoc($product_result);
 $pname = $row_product['product_name'];
  $phsn = $row_product['product_hsn'];
$punit = $row_product['product_units'];
$pdescription = '';
}


       $output .='
  <tr>
    <td style="border-left:1px solid #666666; text-align:center">'.++$sno.'</td>
    <td style="border-left:1px solid #666666;"><strong>'.strtoupper($pname).'</strong>'.$pdescription.'</td>
    <td style="border-left:1px solid #666666; text-align:center">'.$phsn.'</td>
    <td style="border-left:1px solid #666666; text-align:center">'.number_format($row_invoice_item['order_item_qty'],2).' '.$punit.'</td>
    <td style="border-left:1px solid #666666; text-align:center">'.number_format($row_invoice_item['order_item_rate'],2).'</td>
    <td style="border-left:1px solid #666666; text-align:center">'.number_format($row_invoice_item['order_item_qty']*$row_invoice_item['order_item_rate'],2).'</td>
    <td style="border-left:1px solid #666666; text-align:center">'.number_format($row_invoice_item['order_item_cgstp'],1).'</td>
    <td style="border-left:1px solid #666666; text-align:center">'.number_format($row_invoice_item['order_item_cgst_amount'],2).'</td>
    <td style="border-left:1px solid #666666; text-align:center">'.number_format($row_invoice_item['order_item_sgstp'],1).'</td>
    <td style="border-left:1px solid #666666; text-align:center">'.number_format($row_invoice_item['order_item_sgst_amount'],2).'</td>
    <td style="border-left:1px solid #666666;border-right:1px solid #666666; border-right:1px solid #666666; text-align:center">'.number_format($row_invoice_item['order_item_total_amount']+$row_invoice_item['order_item_tdisc_amount'],2).'</td>
  
  </tr>';
  $sumqty +=$row_invoice_item['order_item_qty'];
  $sumAvalue +=$row_invoice_item['order_item_qty']*$row_invoice_item['order_item_rate'];
  $sumcgsta += $row_invoice_item['order_item_cgst_amount'];
  $sumsgsta += $row_invoice_item['order_item_sgst_amount'];
  $sumtdisca += $row_invoice_item['order_item_tdisc_amount'];

} while ($row_invoice_item = mysqli_fetch_assoc($invoice_item_result));

$sno = $sno;
for($s=$sno;$s<=8;$s++)
  { 
  ++$sno;
  $output .='  <tr align="center" style="color:#fff; border-collapse:collapse;">
    <td style="border-left:1px solid #666666;">&nbsp;</td>
  <td style="border-left:1px solid #666666;"></td>
  <td style="border-left:1px solid #666666;"></td>
  <td style="border-left:1px solid #666666;"></td>
  <td style="border-left:1px solid #666666;"></td>
  <td style="border-left:1px solid #666666;"></td>
    <td style="border-left:1px solid #666666;"></td>
  <td style="border-left:1px solid #666666;"></td>
  <td style="border-left:1px solid #666666;"></td>
    <td style="border-left:1px solid #666666;"></td>
  <td style="border-left:1px solid #666666;border-right:1px solid #666666; "></td> 
  </tr>';
  }
  $output .='
    <tr align="center" style="border-collapse:collapse;">
    <td style="border-left:1px solid #666666;">&nbsp;</td>
  <td style="border-left:1px solid #666666;"></td>
  <td style="border-left:1px solid #666666;"></td>
  <td style="border-left:1px solid #666666;"></td>
  <td style="border-left:1px solid #666666;"></td>
  <td style="border-left:1px solid #666666;"></td>
  <td style="border-left:1px solid #666666;"></td>
    <td style="border-left:1px solid #666666;"></td>
  <td style="border-left:1px solid #666666;"></td>
    <td style="border-left:1px solid #666666;">(Round off) (+/-)</td>
  <td style="border-left:1px solid #666666;border-right:1px solid #666666; ">'.number_format($inv_roundoff,2).'</td> 
  </tr>
  <tr align="center" style="border-collapse:collapse;">
     <td style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;"></td>
   <td style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;"></td>
   <td style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;"></td>
   <td style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">'.number_format($sumqty,2).' '.$punit.'</td>
   <td style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;"></td>
   <td style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">'.number_format($sumAvalue,2).'</td>
   <td style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;"></td>
   <td style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">'.number_format($sumcgsta,2).'</td><td style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;"></td>
   <td style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">'.number_format($sumsgsta,2).'</td>
   <td style="border-top:1px solid #666666;border-right:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">'.$inv_totamt.'</td> 
  </tr>';
  


  
  $output .='

  <tr align="center" style="border-collapse:collapse;" height="30px">
     <td style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">PAYMENT</td>
   <td style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">Op. Bal</td>
   <td colspan="2"  style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">'.number_format(($dealer_first_op_bal-$inv_totamt),2).'</td>
   <td style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">This Invoice</td>
   <td colspan="2" style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">'.$inv_totamt.'</td>
   <td style="border-top:1px solid #666666;border-right:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">Total</td>
   <td colspan="3" style="border-right:1px solid #666666;border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">';
    $total_outstanding = ($dealer_first_op_bal-$inv_totamt)+$inv_totamt;
   $output .= number_format($total_outstanding,2).'</td> 
   
  </tr>';
  $output .='
  <tr align="center" style="border-collapse:collapse;vertical-align:bottom;" height="55px">
     <td colspan="2" style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">Signature (Sales Man)</td>
   <td colspan="3" style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">Distributor/Dealer</td>
   <td colspan="4" style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">Cashier</td>
   <td colspan="3" style="border-top:1px solid #666666;border-left:1px solid #666666;border-right:1px solid #666666;border-bottom:1px solid #666666;">Accountant</td>
  </tr>';


}
else
{



 $output .='
      <tr align="center">
    <td rowspan="2" style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;" width="5px">#</td>
    <td rowspan="2" style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">Product Description</td>
  <td rowspan="2" style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">HSN</td>
  <td rowspan="2" style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">Qty</td>
    <td rowspan="2" style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">Rate</td>
    <td colspan="2" style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">IGST</td>
    <td rowspan="2" style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;border-right:1px solid #666666; ">Total</td>
  </tr>
  <tr align="center">
    <td style="border-left:1px solid #666666;border-bottom:1px solid #666666;">%</td>
    <td style="border-left:1px solid #666666;border-bottom:1px solid #666666;">AMT</td>
  
  </tr>';
  $sno = 0;
  do
  {
$item_code = $row_invoice_item['item_id'];
if($item_code==1)
{
  $pname = 'RAW CHILLED MILK';
  $phsn = '04021010';
$punit = 'ltrs';
$pdescription = '<br>FAT : '.number_format($row_invoice_item['order_item_fat'],2).'
  <br>SNF : '.number_format($row_invoice_item['order_item_snf'],2).'
  <br>TS VALUE : '.number_format($row_invoice_item['order_item_ts'],2).'
  <br>TS RATE : '.number_format($row_invoice_item['order_item_tsrate'],2).'';
}
else
{
  $select_product = "SELECT
  *
FROM product_details
WHERE product_code = $item_code AND product_comp_code = $comp_code
";
 $product_result = $mysqli->query( $select_product); 
 $row_product = mysqli_fetch_assoc($product_result);
 $pname = $row_product['product_name'];
  $phsn = $row_product['product_hsn'];
$punit = $row_product['product_units'];
$pdescription = '';
}


       $output .='
  <tr>
    <td style="border-left:1px solid #666666; text-align:center">'.++$sno.'</td>
    <td style="border-left:1px solid #666666;"><strong>'.strtoupper($pname).'</strong>'.$pdescription.'</td>
    <td style="border-left:1px solid #666666; text-align:center">'.$phsn.'</td>
    <td style="border-left:1px solid #666666; text-align:center">'.number_format($row_invoice_item['order_item_qty'],2).' '.$punit.'</td>
    <td style="border-left:1px solid #666666; text-align:center">'.number_format($row_invoice_item['order_item_rate'],2).'</td>
    <td style="border-left:1px solid #666666; text-align:center">'.number_format($row_invoice_item['order_item_igstp'],2).'</td>
    <td style="border-left:1px solid #666666; text-align:center">'.number_format($row_invoice_item['order_item_igst_amount'],2).'</td>
    <td style="border-left:1px solid #666666;border-right:1px solid #666666; border-right:1px solid #666666; text-align:center">'.$row_invoice_item['order_item_total_amount'].'</td>
  
  </tr>';
  $sumqty +=$row_invoice_item['order_item_qty'];
  $sumigsta += $row_invoice_item['order_item_igst_amount'];
} while ($row_invoice_item = mysqli_fetch_assoc($invoice_item_result));

$sno = $sno;
for($s=$sno;$s<=8;$s++)
  { 
  ++$sno;
  $output .='  <tr align="center" style="color:#fff; border-collapse:collapse;">
    <td style="border-left:1px solid #666666;">&nbsp;</td>
  <td style="border-left:1px solid #666666;"></td>
  <td style="border-left:1px solid #666666;"></td>
  <td style="border-left:1px solid #666666;"></td>
  <td style="border-left:1px solid #666666;"></td>
  <td style="border-left:1px solid #666666;"></td>
  <td style="border-left:1px solid #666666;"></td>
  <td style="border-left:1px solid #666666;border-right:1px solid #666666; "></td> 
  </tr>';
  }
  $output .='
  <tr align="center" style="border-collapse:collapse;">
    <td style="border-left:1px solid #666666;">&nbsp;</td>
  <td style="border-left:1px solid #666666;"></td>
  <td style="border-left:1px solid #666666;"></td>
  <td style="border-left:1px solid #666666;"></td>
  
    <td style="border-left:1px solid #666666;"></td>
  <td style="border-left:1px solid #666666;"></td>
    <td style="border-left:1px solid #666666;">(Round off) (+/-)</td>
  <td style="border-left:1px solid #666666;border-right:1px solid #666666; ">'.number_format($inv_roundoff,2).'</td> 
  </tr>
  <tr align="center" style="border-collapse:collapse;">
     <td style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;"></td>
   <td style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;"></td>
   <td style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;"></td>
   <td style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">'.number_format($sumqty,2).' '.$punit.'</td>
   <td style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;"></td>
   <td style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;"></td>
   <td style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">'.number_format($sumigsta,2).'</td>
   <td style="border-top:1px solid #666666;border-right:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">'.$inv_totamt.'</td> 
  </tr>';


  $output .='
  <tr align="center" style="border-collapse:collapse;" height="30px">
     <td style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">PAYMENT</td>
   <td style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">Op. Bal : '.number_format(($dealer_first_op_bal-$inv_totamt),2).'</td>
   <td colspan="2" style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">This Invoice : '.$inv_totamt.'</td>
   <td colspan="4" style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">Total Outstanding : ';
   $total_outstanding = ($dealer_first_op_bal-$inv_totamt)+$inv_totamt;
   $output .= number_format($total_outstanding,2).'</td> 
  </tr>';

  $output .='
  <tr align="center" style="border-collapse:collapse;vertical-align:bottom;" height="55px">
     <td colspan="2" style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">Signature (Sales Man)</td>
   <td colspan="2" style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">Distributor/Dealer</td>
   <td colspan="2" style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">Cashier</td>
   <td colspan="2" style="border-top:1px solid #666666;border-left:1px solid #666666;border-bottom:1px solid #666666;">Accountant</td>
  </tr>';


}
  
  $output .='</table>
  </td></tr></td></tr></table></td></tr></table>
  
';
  
 $output1 = '<p style="page-break-before: always;"></p>';
$compcopy = '<div>Company Copy</div>';
$custcopy = '<div>Customer Copy</div>';
$ul = '<hr>';


echo $output;
if($sno>9)
{echo $output1;}

if($_GET['p']==1)
{
  echo $ul;
echo $output;
echo $output1;
echo '<script type="text/javascript">
         window.onafterprint = window.close;
         window.print();
      </script>';
    }
    else
    {

    }

}
}
?>

